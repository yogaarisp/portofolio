'use client';

import { useState, useEffect, useCallback } from 'react';
import axios from 'axios';
import { FiLoader, FiSave } from 'react-icons/fi';
import Toast from './Toast';

const API = process.env.NEXT_PUBLIC_API_URL;

const SETTING_GROUPS = [
  {
    title: 'Profil',
    icon: '👤',
    keys: [
      { key: 'profile_name', label: 'Nama Lengkap', type: 'text', placeholder: 'Yoga Aditya Pratama' },
      { key: 'profile_title', label: 'Judul / Posisi', type: 'text', placeholder: 'Full Stack Developer' },
      { key: 'profile_motto', label: 'Motto / Tagline', type: 'text', placeholder: 'Building solutions...' },
      { key: 'profile_photo', label: 'URL Foto Profil', type: 'text', placeholder: '/images/profile.jpg' },
      { key: 'profile_cv', label: 'URL File CV', type: 'text', placeholder: '/files/cv.pdf' }
    ]
  },
  {
    title: 'Alamat & Kontak',
    icon: '📍',
    keys: [
      { key: 'contact_email', label: 'Email', type: 'email', placeholder: 'email@gmail.com' },
      { key: 'contact_phone', label: 'Nomor Telepon', type: 'text', placeholder: '628...' },
      { key: 'contact_whatsapp', label: 'WhatsApp (format: 628...)', type: 'text', placeholder: '6285799410169' },
      { key: 'contact_address', label: 'Alamat Lengkap', type: 'textarea', placeholder: 'Jl. ...' },
      { key: 'contact_city', label: 'Kota', type: 'text', placeholder: 'Semarang, Jawa Tengah' }
    ]
  },
  {
    title: 'About / Bio',
    icon: '📝',
    keys: [
      { key: 'about_tagline', label: 'Tagline About', type: 'text', placeholder: 'Passionate Developer...' },
      { key: 'about_bio_1', label: 'Bio Paragraf 1', type: 'textarea', placeholder: 'Deskripsi diri...' },
      { key: 'about_bio_2', label: 'Bio Paragraf 2', type: 'textarea', placeholder: 'Lanjutan deskripsi...' }
    ]
  },
  {
    title: 'Media Sosial',
    icon: '🔗',
    keys: [
      { key: 'social_github', label: 'GitHub URL', type: 'text', placeholder: 'https://github.com/...' },
      { key: 'social_linkedin', label: 'LinkedIn URL', type: 'text', placeholder: 'https://linkedin.com/in/...' },
      { key: 'social_instagram', label: 'Instagram URL', type: 'text', placeholder: 'https://instagram.com/...' },
      { key: 'social_email', label: 'Email Sosial', type: 'email', placeholder: 'email@gmail.com' }
    ]
  },
  {
    title: 'Statistik',
    icon: '📊',
    keys: [
      { key: 'stat_years', label: 'Tahun Pengalaman', type: 'text', placeholder: '5+' },
      { key: 'stat_projects', label: 'Jumlah Proyek', type: 'text', placeholder: '50+' },
      { key: 'stat_clients', label: 'Jumlah Klien', type: 'text', placeholder: '30+' },
      { key: 'stat_support', label: 'Jam Support', type: 'text', placeholder: '24/7' }
    ]
  }
];

export default function SettingsManager() {
  const [settings, setSettings] = useState({});
  const [original, setOriginal] = useState({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [toasts, setToasts] = useState([]);

  const addToast = (message, type = 'success') => {
    const id = Date.now();
    setToasts(prev => [...prev, { id, message, type }]);
    setTimeout(() => setToasts(prev => prev.filter(t => t.id !== id)), 3000);
  };
  const removeToast = (id) => setToasts(prev => prev.filter(t => t.id !== id));

  const fetchSettings = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await axios.get(`${API}/settings`);
      if (data.success) {
        setSettings(data.data);
        setOriginal(data.data);
      }
    } catch {
      addToast('Gagal memuat pengaturan', 'error');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { fetchSettings(); }, [fetchSettings]);

  const handleChange = (key, value) => {
    setSettings(prev => ({ ...prev, [key]: value }));
  };

  const handleSave = async () => {
    setSaving(true);
    const changed = Object.keys(settings).filter(k => settings[k] !== original[k]);

    if (changed.length === 0) {
      addToast('Tidak ada perubahan', 'warning');
      setSaving(false);
      return;
    }

    try {
      await Promise.all(
        changed.map(key =>
          axios.put(`${API}/settings/${key}`, { value: settings[key] })
        )
      );
      setOriginal({ ...settings });
      addToast(`${changed.length} pengaturan berhasil disimpan`);
    } catch {
      addToast('Gagal menyimpan beberapa pengaturan', 'error');
    } finally {
      setSaving(false);
    }
  };

  const hasChanges = Object.keys(settings).some(k => settings[k] !== original[k]);

  if (loading) {
    return (
      <div className="flex justify-center py-16">
        <FiLoader className="text-blue-600 text-2xl animate-spin" />
      </div>
    );
  }

  return (
    <div>
      <Toast toasts={toasts} removeToast={removeToast} />

      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h2 className="text-lg font-semibold text-gray-800">Pengaturan</h2>
          <p className="text-sm text-gray-400">Kelola konten dan informasi portfolio Anda</p>
        </div>
        <button
          onClick={handleSave}
          disabled={saving || !hasChanges}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-xl transition"
        >
          {saving ? (
            <><FiLoader className="animate-spin" /> Menyimpan...</>
          ) : (
            <><FiSave /> Simpan Perubahan</>
          )}
        </button>
      </div>

      {hasChanges && (
        <div className="mb-4 px-4 py-3 bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm rounded-xl">
          Ada perubahan yang belum disimpan. Klik &quot;Simpan Perubahan&quot; untuk menyimpan.
        </div>
      )}

      {/* Settings Groups */}
      <div className="space-y-6">
        {SETTING_GROUPS.map(group => (
          <div
            key={group.title}
            className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm"
          >
            {/* Group Header */}
            <div className="px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
              <span className="text-lg">{group.icon}</span>
              <h3 className="font-semibold text-gray-800">{group.title}</h3>
            </div>

            {/* Fields */}
            <div className="p-6 grid sm:grid-cols-2 gap-5">
              {group.keys.map(({ key, label, type, placeholder }) => (
                <div key={key} className={type === 'textarea' ? 'sm:col-span-2' : ''}>
                  <label className="block text-sm font-medium text-gray-700 mb-1.5">{label}</label>
                  {type === 'textarea' ? (
                    <textarea
                      value={settings[key] || ''}
                      onChange={e => handleChange(key, e.target.value)}
                      placeholder={placeholder}
                      rows={3}
                      className={`w-full px-3 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none transition ${
                        settings[key] !== original[key]
                          ? 'border-yellow-400 bg-yellow-50'
                          : 'border-gray-200'
                      }`}
                    />
                  ) : (
                    <input
                      type={type}
                      value={settings[key] || ''}
                      onChange={e => handleChange(key, e.target.value)}
                      placeholder={placeholder}
                      className={`w-full px-3 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition ${
                        settings[key] !== original[key]
                          ? 'border-yellow-400 bg-yellow-50'
                          : 'border-gray-200'
                      }`}
                    />
                  )}
                </div>
              ))}
            </div>
          </div>
        ))}
      </div>

      {/* Bottom Save Button */}
      <div className="mt-6 flex justify-end">
        <button
          onClick={handleSave}
          disabled={saving || !hasChanges}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium px-6 py-3 rounded-xl transition"
        >
          {saving ? (
            <><FiLoader className="animate-spin" /> Menyimpan...</>
          ) : (
            <><FiSave /> Simpan Perubahan</>
          )}
        </button>
      </div>
    </div>
  );
}
