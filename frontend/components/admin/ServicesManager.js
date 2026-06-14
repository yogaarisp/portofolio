'use client';

import { useState, useEffect, useCallback } from 'react';
import axios from 'axios';
import { FiPlus, FiEdit2, FiTrash2, FiLoader, FiCode, FiServer, FiWifi, FiTool } from 'react-icons/fi';
import Modal from './Modal';
import Toast from './Toast';

const API = process.env.NEXT_PUBLIC_API_URL;

const EMPTY_FORM = { title: '', description: '', icon: 'code' };

const iconOptions = [
  { value: 'code', label: 'Code (Web Dev)', icon: FiCode },
  { value: 'server', label: 'Server (Infrastructure)', icon: FiServer },
  { value: 'network', label: 'Network', icon: FiWifi },
  { value: 'tool', label: 'Tool (IT Support)', icon: FiTool }
];

const iconMap = { code: FiCode, server: FiServer, network: FiWifi, tool: FiTool };

const iconColorMap = {
  code: 'text-blue-600 bg-blue-100',
  server: 'text-indigo-600 bg-indigo-100',
  network: 'text-violet-600 bg-violet-100',
  tool: 'text-sky-600 bg-sky-100'
};

export default function ServicesManager() {
  const [services, setServices] = useState([]);
  const [loading, setLoading] = useState(true);
  const [modalOpen, setModalOpen] = useState(false);
  const [editing, setEditing] = useState(null);
  const [form, setForm] = useState(EMPTY_FORM);
  const [saving, setSaving] = useState(false);
  const [toasts, setToasts] = useState([]);

  const addToast = (message, type = 'success') => {
    const id = Date.now();
    setToasts(prev => [...prev, { id, message, type }]);
    setTimeout(() => setToasts(prev => prev.filter(t => t.id !== id)), 3000);
  };
  const removeToast = (id) => setToasts(prev => prev.filter(t => t.id !== id));

  const fetchServices = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await axios.get(`${API}/services`);
      if (data.success) setServices(data.data);
    } catch {
      addToast('Gagal memuat data layanan', 'error');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { fetchServices(); }, [fetchServices]);

  const openAdd = () => {
    setEditing(null);
    setForm(EMPTY_FORM);
    setModalOpen(true);
  };

  const openEdit = (service) => {
    setEditing(service);
    setForm({
      title: service.title || '',
      description: service.description || '',
      icon: service.icon || 'code'
    });
    setModalOpen(true);
  };

  const handleSave = async (e) => {
    e.preventDefault();
    setSaving(true);
    try {
      if (editing) {
        await axios.put(`${API}/services/${editing.id}`, form);
        addToast('Layanan berhasil diperbarui');
      } else {
        await axios.post(`${API}/services`, form);
        addToast('Layanan berhasil ditambahkan');
      }
      setModalOpen(false);
      fetchServices();
    } catch {
      addToast('Gagal menyimpan', 'error');
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (service) => {
    if (!confirm(`Hapus layanan "${service.title}"?`)) return;
    try {
      await axios.delete(`${API}/services/${service.id}`);
      addToast('Layanan berhasil dihapus');
      fetchServices();
    } catch {
      addToast('Gagal menghapus', 'error');
    }
  };

  return (
    <div>
      <Toast toasts={toasts} removeToast={removeToast} />

      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h2 className="text-lg font-semibold text-gray-800">Layanan</h2>
          <p className="text-sm text-gray-400">{services.length} layanan</p>
        </div>
        <button
          onClick={openAdd}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition"
        >
          <FiPlus />
          Tambah Layanan
        </button>
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <FiLoader className="text-blue-600 text-2xl animate-spin" />
        </div>
      ) : (
        <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
          {services.length === 0 ? (
            <div className="col-span-3 text-center py-16 text-gray-400">
              Belum ada layanan. Tambahkan layanan pertama Anda.
            </div>
          ) : (
            services.map(service => {
              const Icon = iconMap[service.icon] || FiCode;
              const color = iconColorMap[service.icon] || iconColorMap.code;

              return (
                <div
                  key={service.id}
                  className="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition"
                >
                  {/* Icon */}
                  <div className={`w-11 h-11 rounded-xl flex items-center justify-center mb-4 ${color}`}>
                    <Icon className="text-xl" />
                  </div>

                  <h3 className="font-semibold text-gray-800 mb-1.5">{service.title}</h3>
                  <p className="text-sm text-gray-500 leading-relaxed mb-4 line-clamp-3">{service.description}</p>

                  <div className="flex gap-2">
                    <button
                      onClick={() => openEdit(service)}
                      className="flex items-center gap-1.5 text-xs text-blue-600 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition"
                    >
                      <FiEdit2 className="text-xs" /> Edit
                    </button>
                    <button
                      onClick={() => handleDelete(service)}
                      className="flex items-center gap-1.5 text-xs text-red-500 hover:bg-red-50 px-3 py-1.5 rounded-lg transition"
                    >
                      <FiTrash2 className="text-xs" /> Hapus
                    </button>
                  </div>
                </div>
              );
            })
          )}
        </div>
      )}

      {/* Modal */}
      <Modal
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        title={editing ? 'Edit Layanan' : 'Tambah Layanan'}
        size="md"
      >
        <form onSubmit={handleSave} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Judul Layanan <span className="text-red-500">*</span></label>
            <input
              type="text"
              value={form.title}
              onChange={e => setForm(p => ({ ...p, title: e.target.value }))}
              required
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="e.g. Web Development"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea
              value={form.description}
              onChange={e => setForm(p => ({ ...p, description: e.target.value }))}
              rows={4}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
              placeholder="Deskripsi layanan yang Anda tawarkan..."
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">Icon</label>
            <div className="grid grid-cols-2 gap-2">
              {iconOptions.map(({ value, label, icon: Icon }) => (
                <button
                  key={value}
                  type="button"
                  onClick={() => setForm(p => ({ ...p, icon: value }))}
                  className={`flex items-center gap-2.5 px-3 py-2.5 rounded-xl border text-sm transition ${
                    form.icon === value
                      ? 'border-blue-500 bg-blue-50 text-blue-700'
                      : 'border-gray-200 hover:border-gray-300 text-gray-600'
                  }`}
                >
                  <Icon className="flex-shrink-0" />
                  {label}
                </button>
              ))}
            </div>
          </div>

          <div className="flex gap-3 pt-2">
            <button
              type="button"
              onClick={() => setModalOpen(false)}
              className="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition"
            >
              Batal
            </button>
            <button
              type="submit"
              disabled={saving}
              className="flex-1 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition flex items-center justify-center gap-2"
            >
              {saving ? <><FiLoader className="animate-spin" /> Menyimpan...</> : 'Simpan'}
            </button>
          </div>
        </form>
      </Modal>
    </div>
  );
}
