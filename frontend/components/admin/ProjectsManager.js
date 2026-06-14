'use client';

import { useState, useEffect, useCallback } from 'react';
import axios from 'axios';
import { FiPlus, FiEdit2, FiTrash2, FiStar, FiLoader } from 'react-icons/fi';
import Modal from './Modal';
import Toast from './Toast';

const API = process.env.NEXT_PUBLIC_API_URL;

const EMPTY_FORM = {
  title: '', description: '', category: 'Web Development',
  tech_stack: '', project_url: '', client_name: '', status: 'Completed'
};

const STATUS_COLORS = {
  Completed: 'bg-green-100 text-green-700',
  'In Progress': 'bg-yellow-100 text-yellow-700',
  Maintenance: 'bg-orange-100 text-orange-700'
};

export default function ProjectsManager() {
  const [projects, setProjects] = useState([]);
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

  const fetchProjects = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await axios.get(`${API}/projects`);
      if (data.success) setProjects(data.data);
    } catch {
      addToast('Gagal memuat data proyek', 'error');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { fetchProjects(); }, [fetchProjects]);

  const openAdd = () => {
    setEditing(null);
    setForm(EMPTY_FORM);
    setModalOpen(true);
  };

  const openEdit = (project) => {
    setEditing(project);
    setForm({
      title: project.title || '',
      description: project.description || '',
      category: project.category || 'Web Development',
      tech_stack: project.tech_stack || '',
      project_url: project.project_url || '',
      client_name: project.client_name || '',
      status: project.status || 'Completed'
    });
    setModalOpen(true);
  };

  const handleSave = async (e) => {
    e.preventDefault();
    setSaving(true);
    try {
      if (editing) {
        await axios.put(`${API}/projects/${editing.id}`, form);
        addToast('Proyek berhasil diperbarui');
      } else {
        await axios.post(`${API}/projects`, form);
        addToast('Proyek berhasil ditambahkan');
      }
      setModalOpen(false);
      fetchProjects();
    } catch {
      addToast('Gagal menyimpan proyek', 'error');
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (project) => {
    if (!confirm(`Hapus proyek "${project.title}"?`)) return;
    try {
      await axios.delete(`${API}/projects/${project.id}`);
      addToast('Proyek berhasil dihapus');
      fetchProjects();
    } catch {
      addToast('Gagal menghapus proyek', 'error');
    }
  };

  return (
    <div>
      <Toast toasts={toasts} removeToast={removeToast} />

      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h2 className="text-lg font-semibold text-gray-800">Daftar Proyek</h2>
          <p className="text-sm text-gray-400">{projects.length} proyek</p>
        </div>
        <button
          onClick={openAdd}
          className="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition"
        >
          <FiPlus />
          Tambah Proyek
        </button>
      </div>

      {/* Table */}
      {loading ? (
        <div className="flex justify-center py-16">
          <FiLoader className="text-blue-600 text-2xl animate-spin" />
        </div>
      ) : (
        <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
          <div className="overflow-x-auto">
            <table className="w-full text-sm">
              <thead>
                <tr className="bg-slate-50 border-b border-slate-200">
                  <th className="text-left px-5 py-3.5 font-medium text-slate-600">Judul</th>
                  <th className="text-left px-5 py-3.5 font-medium text-slate-600">Kategori</th>
                  <th className="text-left px-5 py-3.5 font-medium text-slate-600">Client</th>
                  <th className="text-left px-5 py-3.5 font-medium text-slate-600">Status</th>
                  <th className="text-left px-5 py-3.5 font-medium text-slate-600">Featured</th>
                  <th className="text-right px-5 py-3.5 font-medium text-slate-600">Aksi</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {projects.length === 0 ? (
                  <tr>
                    <td colSpan={6} className="text-center py-12 text-gray-400">
                      Belum ada proyek. Tambahkan proyek pertama Anda.
                    </td>
                  </tr>
                ) : (
                  projects.map(project => (
                    <tr key={project.id} className="hover:bg-slate-50 transition">
                      <td className="px-5 py-4">
                        <p className="font-medium text-gray-800 line-clamp-1">{project.title}</p>
                        {project.tech_stack && (
                          <p className="text-xs text-gray-400 mt-0.5 line-clamp-1">{project.tech_stack}</p>
                        )}
                      </td>
                      <td className="px-5 py-4">
                        <span className="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">
                          {project.category}
                        </span>
                      </td>
                      <td className="px-5 py-4 text-gray-500">{project.client_name || '-'}</td>
                      <td className="px-5 py-4">
                        <span className={`text-xs px-2.5 py-1 rounded-full ${STATUS_COLORS[project.status] || ''}`}>
                          {project.status}
                        </span>
                      </td>
                      <td className="px-5 py-4">
                        {project.featured ? (
                          <FiStar className="text-yellow-500 text-base" />
                        ) : (
                          <span className="text-gray-300 text-base">—</span>
                        )}
                      </td>
                      <td className="px-5 py-4">
                        <div className="flex gap-2 justify-end">
                          <button
                            onClick={() => openEdit(project)}
                            className="p-2 rounded-lg hover:bg-blue-50 text-blue-600 transition"
                            title="Edit"
                          >
                            <FiEdit2 />
                          </button>
                          <button
                            onClick={() => handleDelete(project)}
                            className="p-2 rounded-lg hover:bg-red-50 text-red-500 transition"
                            title="Hapus"
                          >
                            <FiTrash2 />
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      )}

      {/* Modal */}
      <Modal
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        title={editing ? 'Edit Proyek' : 'Tambah Proyek'}
        size="lg"
      >
        <form onSubmit={handleSave} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Judul <span className="text-red-500">*</span></label>
            <input
              type="text"
              value={form.title}
              onChange={e => setForm(p => ({ ...p, title: e.target.value }))}
              required
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Nama proyek"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea
              value={form.description}
              onChange={e => setForm(p => ({ ...p, description: e.target.value }))}
              rows={3}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
              placeholder="Deskripsi singkat proyek"
            />
          </div>

          <div className="grid grid-cols-2 gap-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
              <select
                value={form.category}
                onChange={e => setForm(p => ({ ...p, category: e.target.value }))}
                className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"
              >
                <option>Web Development</option>
                <option>Infrastructure</option>
                <option>Service</option>
              </select>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-1">Status</label>
              <select
                value={form.status}
                onChange={e => setForm(p => ({ ...p, status: e.target.value }))}
                className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"
              >
                <option>Completed</option>
                <option>In Progress</option>
                <option>Maintenance</option>
              </select>
            </div>
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Tech Stack</label>
            <input
              type="text"
              value={form.tech_stack}
              onChange={e => setForm(p => ({ ...p, tech_stack: e.target.value }))}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="e.g. React, Node.js, MySQL (pisahkan dengan koma)"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">URL Proyek</label>
            <input
              type="url"
              value={form.project_url}
              onChange={e => setForm(p => ({ ...p, project_url: e.target.value }))}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="https://..."
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Nama Client</label>
            <input
              type="text"
              value={form.client_name}
              onChange={e => setForm(p => ({ ...p, client_name: e.target.value }))}
              className="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Nama klien atau perusahaan"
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
