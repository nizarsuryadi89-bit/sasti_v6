<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Fondasi PatasAI STEP 2. Belum menghubungi provider AI atau data tools. */
class PatasAI extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Patas_ai_access');
    }

    public function index()
    {
        if (!$this->patas_ai_access->require_access()) return;
        if ($this->input->method() !== 'get') {
            $this->output->set_header('Allow: GET');
            show_error('Halaman ini hanya menerima GET.', 405);
            return;
        }
        $data = [
            'title' => 'PatasAI',
            'judul' => 'PatasAI',
            'user_context' => $this->patas_ai_access->user_context(),
            'module_status' => $this->getModuleStatus(),
            'tool_token' => $this->patas_ai_access->tool_token()
        ];
        $this->load->view('head', $data);
        $this->load->view('ai_chat', $data);
        $this->load->view('footer', $data);
    }

    public function run_tool()
    {
        $accessStatus = $this->patas_ai_access->decision();
        if ($accessStatus !== 200) {
            $code = $accessStatus === 401 ? 'UNAUTHENTICATED' : ($accessStatus === 403 ? 'FORBIDDEN' : 'DATA_NOT_AVAILABLE');
            $message = $accessStatus === 401 ? 'Autentikasi diperlukan untuk menggunakan tool PatasAI.'
                : ($accessStatus === 403 ? 'Anda tidak memiliki izin untuk menggunakan PatasAI.' : 'Konfigurasi akses PatasAI belum tersedia.');
            $this->output->set_status_header($this->errorHttpStatus($code))->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'tool' => 'unknown', 'error' => ['code' => $code, 'message' => $message]]));
            return;
        }
        if ($this->input->method() !== 'post') {
            $this->output->set_header('Allow: POST')->set_status_header(405)
                ->set_content_type('application/json')->set_output(json_encode([
                    'success' => false, 'tool' => 'unknown',
                    'error' => ['code' => 'INVALID_PARAMETER', 'message' => 'Tool hanya menerima POST.']
                ]));
            return;
        }
        if (!$this->patas_ai_access->valid_tool_token($this->input->post('tool_token'))) {
            $this->output->set_status_header(403)->set_content_type('application/json')->set_output(json_encode([
                'success' => false, 'tool' => 'unknown',
                'error' => ['code' => 'FORBIDDEN', 'message' => 'Token form tidak valid atau kedaluwarsa.']
            ]));
            return;
        }
        $this->load->library('Patas_ai_tool_registry');
        $tool = $this->input->post('tool');
        $parameters = [];
        foreach (['date_from','date_to','kelas_id','student_id'] as $field) {
            $value = $this->input->post($field, true);
            if ($value !== null && $value !== '') $parameters[$field] = $value;
        }
        $result = $this->patas_ai_tool_registry->execute($tool, $parameters);
        $status = $result['success'] ? 200 : $this->errorHttpStatus($result['error']['code']);
        $this->output->set_status_header($status)->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    protected function getModuleStatus()
    {
        return [
            ['label' => 'Modul PatasAI', 'ready' => true],
            ['label' => 'Authentication', 'ready' => true],
            ['label' => 'User Context', 'ready' => true],
            ['label' => 'Conversation Foundation', 'ready' => true],
            ['label' => 'Controlled Data Tools', 'ready' => true],
            ['label' => 'AI Provider', 'ready' => false],
            ['label' => 'Knowledge Base', 'ready' => false],
            ['label' => 'AI Insight', 'ready' => false],
            ['label' => 'AI Action', 'ready' => false]
        ];
    }

    protected function errorHttpStatus($code)
    {
        if ($code === 'UNAUTHENTICATED') return 401;
        if ($code === 'FORBIDDEN') return 403;
        if ($code === 'NOT_FOUND') return 404;
        if ($code === 'INVALID_PARAMETER') return 422;
        if ($code === 'DATA_NOT_AVAILABLE') return 503;
        return 500;
    }
}
