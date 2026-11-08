const defaultHeaders = {
  'Content-Type': 'application/json'
};

async function request(baseUrl, endpoint, { method = 'GET', token = null, body = null } = {}) {
  const headers = { ...defaultHeaders };
  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  const response = await fetch(`${baseUrl.replace(/\/$/, '')}${endpoint}`, {
    method,
    headers,
    body: body ? JSON.stringify(body) : null
  });

  let json;
  try {
    json = await response.json();
  } catch (e) {
    throw new Error('Respons server tidak valid');
  }

  if (!response.ok || !json.success) {
    throw new Error(json.message || `Request gagal (${response.status})`);
  }

  return json.data;
}

export function login(baseUrl, username, password) {
  return request(baseUrl, '/api/mobile/login', {
    method: 'POST',
    body: { username, password }
  });
}

export function getDashboard(baseUrl, token) {
  return request(baseUrl, '/api/mobile/dashboard', { token });
}

export function getMe(baseUrl, token) {
  return request(baseUrl, '/api/mobile/me', { token });
}

export function getAbsensi(baseUrl, token, nim = null) {
  const query = nim ? `?nim=${encodeURIComponent(nim)}&limit=50` : '?limit=50';
  return request(baseUrl, `/api/mobile/absensi${query}`, { token });
}

export function getReward(baseUrl, token, nim = null) {
  const query = nim ? `?nim=${encodeURIComponent(nim)}&limit=50` : '?limit=50';
  return request(baseUrl, `/api/mobile/reward${query}`, { token });
}

export function getPelanggaran(baseUrl, token, nim = null) {
  const query = nim ? `?nim=${encodeURIComponent(nim)}&limit=50` : '?limit=50';
  return request(baseUrl, `/api/mobile/pelanggaran${query}`, { token });
}

export function getNotifikasi(baseUrl, token) {
  return request(baseUrl, '/api/mobile/notifikasi?limit=50', { token });
}

export function markNotifikasiRead(baseUrl, token, id) {
  return request(baseUrl, '/api/mobile/notifikasi/read', {
    method: 'POST',
    token,
    body: { id }
  });
}

export function getSiswa(baseUrl, token, search = '') {
  const query = search ? `?search=${encodeURIComponent(search)}&limit=100` : '?limit=100';
  return request(baseUrl, `/api/mobile/siswa${query}`, { token });
}
