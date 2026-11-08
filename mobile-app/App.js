import React, { useEffect, useMemo, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  SafeAreaView,
  StyleSheet,
  Text,
  TextInput,
  TouchableOpacity,
  View
} from 'react-native';
import AsyncStorage from '@react-native-async-storage/async-storage';
import {
  getAbsensi,
  getDashboard,
  getNotifikasi,
  getPelanggaran,
  getReward,
  getSiswa,
  login,
  markNotifikasiRead
} from './src/api';

const STORAGE_KEY = 'sasti_mobile_auth';
const BASE_URL_KEY = 'sasti_mobile_base_url';

const sectionsByRole = {
  siswa: ['dashboard', 'absensi', 'reward', 'pelanggaran', 'notifikasi'],
  orangtua: ['dashboard', 'absensi', 'reward', 'pelanggaran', 'notifikasi'],
  guru: ['dashboard', 'siswa', 'absensi', 'reward', 'pelanggaran']
};

const sectionLabel = {
  dashboard: 'Dashboard',
  siswa: 'Daftar Siswa',
  absensi: 'Absensi',
  reward: 'Reward',
  pelanggaran: 'Pelanggaran',
  notifikasi: 'Notifikasi'
};

export default function App() {
  const [baseUrl, setBaseUrl] = useState('http://localhost/sasti_v5');
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [token, setToken] = useState('');
  const [user, setUser] = useState(null);
  const [activeSection, setActiveSection] = useState('dashboard');
  const [items, setItems] = useState([]);
  const [dashboard, setDashboard] = useState(null);
  const [selectedNim, setSelectedNim] = useState('');
  const [searchSiswa, setSearchSiswa] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const role = user?.role || null;
  const sections = useMemo(() => sectionsByRole[role] || [], [role]);

  useEffect(() => {
    (async () => {
      const authRaw = await AsyncStorage.getItem(STORAGE_KEY);
      const savedBaseUrl = await AsyncStorage.getItem(BASE_URL_KEY);
      if (savedBaseUrl) setBaseUrl(savedBaseUrl);
      if (authRaw) {
        const auth = JSON.parse(authRaw);
        setToken(auth.token);
        setUser(auth.user);
      }
    })();
  }, []);

  useEffect(() => {
    if (token && user) {
      loadSection('dashboard');
    }
  }, [token, user]);

  async function handleLogin() {
    setLoading(true);
    setError('');
    try {
      const data = await login(baseUrl, username, password);
      setToken(data.token);
      setUser(data.user);
      setActiveSection('dashboard');
      await AsyncStorage.setItem(STORAGE_KEY, JSON.stringify({ token: data.token, user: data.user }));
      await AsyncStorage.setItem(BASE_URL_KEY, baseUrl);
    } catch (e) {
      setError(e.message);
    } finally {
      setLoading(false);
    }
  }

  async function handleLogout() {
    setToken('');
    setUser(null);
    setItems([]);
    setDashboard(null);
    setSelectedNim('');
    await AsyncStorage.removeItem(STORAGE_KEY);
  }

  async function loadSection(section) {
    if (!token) return;
    setActiveSection(section);
    setLoading(true);
    setError('');

    try {
      if (section === 'dashboard') {
        const data = await getDashboard(baseUrl, token);
        setDashboard(data);
        setItems([]);
      } else if (section === 'absensi') {
        const data = await getAbsensi(baseUrl, token, role === 'guru' ? selectedNim || null : null);
        setItems(data.items || []);
      } else if (section === 'reward') {
        const data = await getReward(baseUrl, token, role === 'guru' ? selectedNim || null : null);
        setItems(data.items || []);
      } else if (section === 'pelanggaran') {
        const data = await getPelanggaran(baseUrl, token, role === 'guru' ? selectedNim || null : null);
        setItems(data.items || []);
      } else if (section === 'notifikasi') {
        const data = await getNotifikasi(baseUrl, token);
        setItems(data.items || []);
      } else if (section === 'siswa') {
        const data = await getSiswa(baseUrl, token, searchSiswa);
        setItems(data.items || []);
      }
    } catch (e) {
      setError(e.message);
      setItems([]);
    } finally {
      setLoading(false);
    }
  }

  async function handleReadNotif(item) {
    try {
      await markNotifikasiRead(baseUrl, token, item.id);
      await loadSection('notifikasi');
    } catch (e) {
      setError(e.message);
    }
  }

  if (!token || !user) {
    return (
      <SafeAreaView style={styles.container}>
        <View style={styles.card}>
          <Text style={styles.title}>SASTI Mobile</Text>
          <Text style={styles.subtitle}>Login Guru / Siswa / Orang Tua</Text>

          <TextInput
            style={styles.input}
            placeholder="Base URL API (contoh: http://192.168.1.10/sasti_v5)"
            value={baseUrl}
            onChangeText={setBaseUrl}
            autoCapitalize="none"
          />

          <TextInput
            style={styles.input}
            placeholder="Username"
            value={username}
            onChangeText={setUsername}
            autoCapitalize="none"
          />
          <TextInput
            style={styles.input}
            placeholder="Password"
            value={password}
            onChangeText={setPassword}
            secureTextEntry
          />

          {error ? <Text style={styles.error}>{error}</Text> : null}

          <TouchableOpacity style={styles.button} onPress={handleLogin} disabled={loading}>
            <Text style={styles.buttonText}>{loading ? 'Memproses...' : 'Masuk'}</Text>
          </TouchableOpacity>
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.container}>
      <View style={styles.header}>
        <View>
          <Text style={styles.headerTitle}>SASTI Mobile</Text>
          <Text style={styles.headerSub}>Login sebagai: {user.role}</Text>
        </View>
        <TouchableOpacity style={styles.logoutButton} onPress={handleLogout}>
          <Text style={styles.logoutText}>Keluar</Text>
        </TouchableOpacity>
      </View>

      <View style={styles.tabRow}>
        {sections.map((section) => (
          <TouchableOpacity
            key={section}
            onPress={() => loadSection(section)}
            style={[styles.tab, activeSection === section && styles.tabActive]}
          >
            <Text style={[styles.tabText, activeSection === section && styles.tabTextActive]}>
              {sectionLabel[section]}
            </Text>
          </TouchableOpacity>
        ))}
      </View>

      {role === 'guru' && ['absensi', 'reward', 'pelanggaran'].includes(activeSection) ? (
        <View style={styles.inlineForm}>
          <TextInput
            style={[styles.input, styles.inputInline]}
            placeholder="Masukkan NIM siswa"
            value={selectedNim}
            onChangeText={setSelectedNim}
            autoCapitalize="none"
          />
          <TouchableOpacity style={styles.smallButton} onPress={() => loadSection(activeSection)}>
            <Text style={styles.buttonText}>Load</Text>
          </TouchableOpacity>
        </View>
      ) : null}

      {role === 'guru' && activeSection === 'siswa' ? (
        <View style={styles.inlineForm}>
          <TextInput
            style={[styles.input, styles.inputInline]}
            placeholder="Cari siswa"
            value={searchSiswa}
            onChangeText={setSearchSiswa}
          />
          <TouchableOpacity style={styles.smallButton} onPress={() => loadSection('siswa')}>
            <Text style={styles.buttonText}>Cari</Text>
          </TouchableOpacity>
        </View>
      ) : null}

      {error ? <Text style={styles.error}>{error}</Text> : null}

      {loading ? <ActivityIndicator style={styles.loader} size="large" /> : null}

      {!loading && activeSection === 'dashboard' ? (
        <View style={styles.card}>
          <Text style={styles.title}>Ringkasan</Text>
          <Text style={styles.itemText}>{JSON.stringify(dashboard, null, 2)}</Text>
        </View>
      ) : null}

      {!loading && activeSection !== 'dashboard' ? (
        <FlatList
          data={items}
          keyExtractor={(item, index) => String(item.id || item.nim || item.nis || index)}
          contentContainerStyle={styles.listContent}
          renderItem={({ item }) => (
            <View style={styles.listItem}>
              <Text style={styles.itemTitle}>{item.nama || item.judul || item.nim || 'Item'}</Text>
              <Text style={styles.itemText}>{JSON.stringify(item, null, 2)}</Text>

              {activeSection === 'notifikasi' && item.status === 'unread' ? (
                <TouchableOpacity style={styles.smallButton} onPress={() => handleReadNotif(item)}>
                  <Text style={styles.buttonText}>Tandai Dibaca</Text>
                </TouchableOpacity>
              ) : null}
            </View>
          )}
          ListEmptyComponent={<Text style={styles.empty}>Tidak ada data</Text>}
        />
      ) : null}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f2f5f9',
    padding: 16
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12
  },
  headerTitle: {
    fontSize: 20,
    fontWeight: '700',
    color: '#1f2937'
  },
  headerSub: {
    fontSize: 13,
    color: '#6b7280'
  },
  card: {
    backgroundColor: '#ffffff',
    borderRadius: 12,
    padding: 14,
    borderWidth: 1,
    borderColor: '#e5e7eb'
  },
  title: {
    fontSize: 18,
    fontWeight: '700',
    color: '#1f2937',
    marginBottom: 6
  },
  subtitle: {
    fontSize: 14,
    color: '#6b7280',
    marginBottom: 12
  },
  input: {
    backgroundColor: '#fff',
    borderWidth: 1,
    borderColor: '#d1d5db',
    borderRadius: 8,
    paddingHorizontal: 10,
    paddingVertical: 10,
    marginBottom: 10
  },
  inputInline: {
    flex: 1,
    marginBottom: 0
  },
  button: {
    backgroundColor: '#0f766e',
    borderRadius: 8,
    paddingVertical: 12,
    alignItems: 'center'
  },
  smallButton: {
    backgroundColor: '#0f766e',
    borderRadius: 8,
    paddingVertical: 10,
    paddingHorizontal: 14,
    marginLeft: 8,
    alignItems: 'center',
    justifyContent: 'center'
  },
  buttonText: {
    color: '#fff',
    fontWeight: '600'
  },
  error: {
    color: '#dc2626',
    marginBottom: 8
  },
  tabRow: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    marginBottom: 10
  },
  tab: {
    borderWidth: 1,
    borderColor: '#cbd5e1',
    borderRadius: 20,
    paddingHorizontal: 12,
    paddingVertical: 6,
    backgroundColor: '#fff'
  },
  tabActive: {
    backgroundColor: '#0f766e',
    borderColor: '#0f766e'
  },
  tabText: {
    color: '#334155',
    fontWeight: '600'
  },
  tabTextActive: {
    color: '#fff'
  },
  listContent: {
    paddingBottom: 40
  },
  listItem: {
    backgroundColor: '#fff',
    borderRadius: 10,
    padding: 12,
    marginBottom: 10,
    borderWidth: 1,
    borderColor: '#e5e7eb'
  },
  itemTitle: {
    fontWeight: '700',
    color: '#111827',
    marginBottom: 4
  },
  itemText: {
    color: '#374151',
    fontSize: 12
  },
  empty: {
    textAlign: 'center',
    marginTop: 20,
    color: '#6b7280'
  },
  loader: {
    marginTop: 20
  },
  inlineForm: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 10
  },
  logoutButton: {
    backgroundColor: '#ef4444',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8
  },
  logoutText: {
    color: '#fff',
    fontWeight: '600'
  }
});
