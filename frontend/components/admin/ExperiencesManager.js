'use client';

import { useState, useEffect, useCallback } from 'react';
import axios from 'axios';
import { FiPlus, FiEdit2, FiTrash2, FiLoader, FiBriefcase } from 'react-icons/fi';
import Modal from './Modal';
import Toast from './Toast';

const API = process.env.NEXT_PUBLIC_API_URL;

const EMPTY_FORM = {
  year_range: '', position: '', company: '', description: '', order_index: 0
};

export default function ExperiencesManager() {
  const [experiences, setExperiences] = useState([]);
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

  const fetchExperiences = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await axios.get(`${API}/experiences`);
      if (data.success) setExperiences(data.data);
    } catch {
      addToast('Gagal memuat data pengalaman', 'error');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { fetchExperiences(); }, [fetchExperiences]);

  const openAdd = () => {
    setEditing(null);
    setForm(EMPTY_FORM);
    setModalOpen(true);
  };

  const openEdit = (exp) => {
    setEditing(exp);
    setForm({
      year_range: exp.year_range || '',
      position: exp.position || '',
      company: exp.company || '',
      description: exp.description || '',
      order_index: exp.order_index || 0
    });
    setModalOpen(true);
  };

  const handleSave = async (e) => {
    e.preventDefault();
    setSaving(true);
    try {
      if (editing) {
        await axios.put(`${API}/experiences/${editing.id}`, form);
        addToast('Pengalaman berhasil diperbarui');
      } else {
        await axios.post(`${API}/experiences`, form);
        addToast('Pengalaman berhasil ditambahkan');
      }
      setModalOpen(false);
      fetchExperiences();
    } catch {
      addToast('Gagal menyimpan', 'error');
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (exp) => {
    if (!confirm(`Hapus pengalaman "${exp.position} di ${exp.company}"?`)) return;
    try {
      await axios.delete(`${API}/experiences/${exp.id}`);
      addToast('Pengalaman berhasil dihapus');
      fetchExperiences();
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
          <h2 className="text-lg font-semibold text-gray-800">Riwayat Pengalaman</h2>
          <p className="text-sm text-gray-400">{experiences.length} entri</p>
        </div>
        <button
          onClick={openAdd}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition"
        >
          <FiPlus />
          Tambah Pengalaman
        </button>
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <FiLoader className="text-blue-600 text-2xl animate-spin" />
        </div>
      ) : (
        <div className="space-y-4">
          {experiences.length === 0 ? (
            <div className="text-center py-16 text-gray-400">
              <FiBriefcase className="text-4xl mx-auto mb-3 opacity-30" />
              <p>Belum ada pengalaman. Tambahkan pengalaman pertama Anda.</p>
            </div>
          ) : (
            experiences.map(exp => (
              <div
                key={exp.id}
                className="bg-white rounded-2xl border border-slate-200 p-5 flex gap-4 hover:shadow-md transition"
              >
                {/* Icon */}
                <div className="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                  <FiBriefcase className="text-blue-600" />
                </div>

                {/* Content */}
                <div className="flex-1 min-w-0">
                  <div className="flex flex-wrap items-start justify-between gap-2 mb-1">
                    <div>
                      <p className="font-semibold text-gray-800">{exp.position}</p>
                      <p className="text-blue-600 text-sm">{exp.company}</p>
                    </div>
                    <span className="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full whitespace-nowrap">
                      {exp.year_range}
                    </span>
                  </div>
                  {exp.description && (
                    <p className="text-sm text-gray-500 mt-2 leading-relaxed line-clamp-2">{exp.description}</p>
                  )}
                  <p className="text-xs text-gray-300 mt-1">Urutan: {exp.order_index}</p>
                </div>

                {/* Actions */}
                <div className="flex gap-2 flex-shrink-0">
                  <button
                    onClick={() => openEdit(exp)}
                    className="p-2 rounded-lg hover:bg-blue-50 text-blue-600 transition"
                    title="Edit"
                  >
                    <FiEdit2 />
                  </button>
                  <button
                    onClick={() => handleDelete(exp)}
                    className="p-2 rounded-lg hover:bg-red-50 text-red-500 transition"
                    title="Hapus"
                  >
                    <FiTrash2 />
                  </button>
                </div>
              </div>
            ))
          )}
        </div>
      )}

      {/* Modal */}
      <Modal
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        title={editing ? 'Edit Pengalaman' : 'Tambah Pengalaman'}
        size="md"
      >
        <form onSubmit={handleSave} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Rentang Tahun <span className="text-red-500">*</span></label>
            <input
              type="text"
              value={form.year_range}
              onChange={e => setForm(p => ({ ...p, year_range: e.target.value }))}
              required
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="e.g. 2022 - Sekarang"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Posisi / Jabatan <span className="text-red-500">*</span></label>
            <input
              type="text"
              value={form.position}
              onChange={e => setForm(p => ({ ...p, position: e.target.value }))}
              required
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="e.g. Full Stack Developer"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Perusahaan / Institusi <span className="text-red-500">*</span></label>
            <input
              type="text"
              value={form.company}
              onChange={e => setForm(p => ({ ...p, company: e.target.value }))}
              required
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="e.g. PT. Teknologi Maju"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea
              value={form.description}
              onChange={e => setForm(p => ({ ...p, description: e.target.value }))}
              rows={4}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
              placeholder="Deskripsi pekerjaan dan tanggung jawab..."
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input
              type="number"
              value={form.order_index}
              onChange={e => setForm(p => ({ ...p, order_index: parseInt(e.target.value) || 0 }))}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              min={0}
            />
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
