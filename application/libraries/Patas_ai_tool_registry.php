<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Fixed allowlist dispatcher untuk controlled data tools PatasAI. */
class Patas_ai_tool_registry
{
    protected $ci;
    protected $registry;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->library('Patas_ai_authorization');
        $this->ci->load->model('Patas_ai_tool_model');
        $this->registry = [
            'get_current_user_context' => [
                'description' => 'Konteks minimal user aktif.', 'required_permission' => 'authenticated',
                'handler' => 'handle_current_user_context', 'status' => 'active'
            ],
            'get_lateness_summary' => [
                'description' => 'Ringkasan keterlambatan dalam scope yang diizinkan.', 'required_permission' => 'student_or_class_scope',
                'handler' => 'handle_lateness_summary', 'status' => 'active'
            ],
            'get_class_summary' => [
                'description' => 'Ringkasan minimal satu kelas yang diizinkan.', 'required_permission' => 'class_scope',
                'handler' => 'handle_class_summary', 'status' => 'active'
            ]
        ];
    }

    public function definitions()
    {
        $result = [];
        foreach ($this->registry as $name => $definition) {
            $result[$name] = [
                'tool_name' => $name, 'description' => $definition['description'],
                'required_permission' => $definition['required_permission'], 'status' => $definition['status']
            ];
        }
        return $result;
    }

    public function execute($toolName, array $parameters = [], $conversationId = null)
    {
        $initialContext = $this->ci->patas_ai_authorization->context();
        if (!$initialContext) return $this->failure(is_string($toolName) ? $toolName : 'unknown', 'UNAUTHENTICATED', 'Autentikasi diperlukan untuk menggunakan tool PatasAI.');
        if (!is_string($toolName) || !isset($this->registry[$toolName]) || $this->registry[$toolName]['status'] !== 'active') {
            $result = $this->failure('unknown', 'INVALID_PARAMETER', 'Nama tool tidak valid.');
            $this->audit('unknown', [], $result, $conversationId, $initialContext);
            return $result;
        }
        $validated = $this->validate_parameters($toolName, $parameters);
        if (!$validated['valid']) {
            $result = $this->failure($toolName, 'INVALID_PARAMETER', $validated['message']);
            $this->audit($toolName, $parameters, $result, $conversationId, null);
            return $result;
        }
        $parameters = $validated['parameters'];
        $authorization = $this->ci->patas_ai_authorization->authorize($toolName, $parameters);
        if (!$authorization['allowed']) {
            $result = $this->failure($toolName, $authorization['code'], $authorization['message']);
            $context = $this->ci->patas_ai_authorization->context();
            $this->audit($toolName, $parameters, $result, $conversationId, $context);
            return $result;
        }

        try {
            $handler = $this->registry[$toolName]['handler'];
            $data = $this->{$handler}($parameters, $authorization);
            $result = $this->success($toolName, $data, $authorization['context']['user_id']);
            if (!$this->audit($toolName, $parameters, $result, $conversationId, $authorization['context'])) {
                return $this->failure($toolName, 'DATA_NOT_AVAILABLE', 'Pencatatan audit tool belum tersedia.');
            }
            return $result;
        } catch (Throwable $exception) {
            log_message('error', 'PatasAI controlled tool failed: ' . $toolName . ' / ' . get_class($exception));
            $result = $this->failure($toolName, 'INTERNAL_ERROR', 'Tool tidak dapat diproses saat ini.');
            $this->audit($toolName, $parameters, $result, $conversationId, $authorization['context']);
            return $result;
        }
    }

    protected function handle_current_user_context(array $parameters, array $authorization)
    {
        $c = $authorization['context'];
        return [
            'user_id' => $c['user_id'], 'name' => $c['nama'], 'role' => $c['role'],
            'guru_id' => $c['guru_id'], 'siswa_id' => $c['siswa_id'],
            'kelas_id' => $c['kelas_id'], 'wali_kelas_id' => $c['wali_kelas_id']
        ];
    }

    protected function handle_lateness_summary(array $parameters, array $authorization)
    {
        $from = $parameters['date_from'];
        $to = $parameters['date_to'];
        $includeStudents = isset($parameters['kelas_id']) || isset($parameters['student_id']);
        $summary = $this->ci->Patas_ai_tool_model->get_lateness_summary(
            $from, $to, $authorization['class_ids'], $authorization['student_id'], $includeStudents
        );
        return [
            'period' => ['from' => $from, 'to' => $to],
            'total_late' => $summary['total_late'],
            'students' => $summary['students'],
            'definition' => 'Catatan pelanggaran keterlambatan master 53, 111, dan 112; siswa aktif.',
            'scope' => $includeStudents ? 'authorized_detail' : 'authorized_aggregate'
        ];
    }

    protected function handle_class_summary(array $parameters, array $authorization)
    {
        $classId = $authorization['class_ids'][0];
        $identity = $this->ci->Patas_ai_tool_model->get_class_identity($classId);
        if (!$identity) throw new OutOfBoundsException('Class not found.');
        $today = date('Y-m-d');
        $late = $this->ci->Patas_ai_tool_model->get_lateness_summary($today, $today, [$classId], null, false);
        return [
            'kelas_id' => $identity['kelas_id'], 'kelas' => $identity['kelas'],
            'tahun_ajaran' => $identity['tahun_ajaran'],
            'total_students' => $this->ci->Patas_ai_tool_model->count_active_students($classId),
            'attendance_summary' => ['status' => 'not_available'],
            'lateness_summary' => ['status' => 'available', 'date' => $today, 'total_late' => $late['total_late']],
            'violation_summary' => ['status' => 'not_available'],
            'reward_summary' => ['status' => 'not_available'],
            'academic_summary' => ['status' => 'not_available']
        ];
    }

    protected function validate_parameters($toolName, array $parameters)
    {
        $allowed = $toolName === 'get_lateness_summary' ? ['date_from','date_to','kelas_id','student_id']
            : ($toolName === 'get_class_summary' ? ['kelas_id'] : []);
        foreach (array_keys($parameters) as $key) {
            if (!is_string($key) || !in_array($key, $allowed, true)) return ['valid' => false, 'message' => 'Parameter tidak dikenali.'];
        }
        if (isset($parameters['kelas_id']) && (!is_scalar($parameters['kelas_id']) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $parameters['kelas_id']))) {
            return ['valid' => false, 'message' => 'kelas_id tidak valid.'];
        }
        if (isset($parameters['student_id']) && (!is_scalar($parameters['student_id']) || !preg_match('/^[A-Za-z0-9-]{1,20}$/D', (string) $parameters['student_id']))) {
            return ['valid' => false, 'message' => 'student_id tidak valid.'];
        }
        if (isset($parameters['kelas_id'])) $parameters['kelas_id'] = (int) $parameters['kelas_id'];
        if (isset($parameters['student_id'])) $parameters['student_id'] = (string) $parameters['student_id'];

        if ($toolName === 'get_lateness_summary') {
            $parameters['date_from'] = isset($parameters['date_from']) && $parameters['date_from'] !== '' ? $parameters['date_from'] : date('Y-m-d');
            $parameters['date_to'] = isset($parameters['date_to']) && $parameters['date_to'] !== '' ? $parameters['date_to'] : $parameters['date_from'];
            foreach (['date_from','date_to'] as $field) {
                if (!$this->valid_date($parameters[$field])) return ['valid' => false, 'message' => $field . ' harus berformat YYYY-MM-DD.'];
            }
            $from = new DateTimeImmutable($parameters['date_from']);
            $to = new DateTimeImmutable($parameters['date_to']);
            if ($to < $from || $from->diff($to)->days > 31) return ['valid' => false, 'message' => 'Rentang tanggal harus 0 sampai 31 hari.'];
        }
        return ['valid' => true, 'parameters' => $parameters];
    }

    protected function valid_date($value)
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) return false;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value;
    }

    protected function success($tool, array $data, $userId)
    {
        return ['success' => true, 'tool' => $tool, 'data' => $data,
            'meta' => ['requested_by' => (int) $userId, 'generated_at' => date(DATE_ATOM)]];
    }

    protected function failure($tool, $code, $message)
    {
        return ['success' => false, 'tool' => $tool, 'error' => ['code' => $code, 'message' => $message]];
    }

    protected function audit($toolName, array $parameters, array $result, $conversationId, $context)
    {
        if (!$context || empty($context['user_id'])) return false;
        $safeParameters = [
            'date_from' => $parameters['date_from'] ?? null, 'date_to' => $parameters['date_to'] ?? null,
            'class_filter' => isset($parameters['kelas_id']), 'student_filter' => isset($parameters['student_id'])
        ];
        $summary = $result['success']
            ? (isset($result['data']['total_late']) ? $result['data']['total_late'] . ' lateness records returned' : 'Tool completed')
            : 'Tool ' . strtolower($result['error']['code']);
        return $this->ci->Patas_ai_tool_model->insert_tool_log([
            'conversation_id' => $this->valid_conversation_id($conversationId),
            'user_id' => (int) $context['user_id'], 'tool_name' => $toolName,
            'parameters' => json_encode($safeParameters), 'result_summary' => $summary,
            'status' => $result['success'] ? 'success' : ($result['error']['code'] === 'INTERNAL_ERROR' ? 'failed' : 'denied'),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    protected function valid_conversation_id($value)
    {
        return is_scalar($value) && preg_match('/^[1-9][0-9]{0,19}$/D', (string) $value) ? (string) $value : null;
    }
}
