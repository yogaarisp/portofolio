'use client';

import { useState, useEffect, useCallback } from 'react';
import axios from 'axios';
import { FiTrash2, FiLoader, FiMail, FiUser, FiCalendar, FiMessageSquare } from 'react-icons/fi';
import Toast from './Toast';

const API = process.env.NEXT_PUBLIC_API_URL;

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('id-ID', {
    day: '2-digit', month: 'long', year: 'numeric',
    hour: '2-digit', minute: '2-digit'
  });
}

export default function MessagesManager() {
  const [messages, setMessages] = useState([]);
  const [loading, setLoading] = useState(true);
  const [toasts, setToasts] = useState([]);

  const addToast = (message, type = 'success') => {
    const id = Date.now();
    setToasts(prev => [...prev, { id, message, type }]);
    setTimeout(() => setToasts(prev => prev.filter(t => t.id !== id)), 3000);
  };
  const removeToast = (id) => setToasts(prev => prev.filter(t => t.id !== id));

  const fetchMessages = useCallback(async () => {
    setLoading(true);
    try {
      const { data } = await axios.get(`${API}/messages`);
      if (data.success) setMessages(data.data);
    } catch {
      addToast('Gagal memuat pesan', 'error');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => { fetchMessages(); }, [fetchMessages]);

  const handleDelete = async (msg) => {
    if (!confirm(`Hapus pesan dari "${msg.name}"?`)) return;
    try {
      await axios.delete(`${API}/messages/${msg.id}`);
      addToast('Pesan berhasil dihapus');
      fetchMessages();
    } catch {
      addToast('Gagal menghapus pesan', 'error');
    }
  };

  return (
    <div>
      <Toast toasts={toasts} removeToast={removeToast} />

      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h2 className="text-lg font-semibold text-gray-800">Kotak Masuk</h2>
          <p className="text-sm text-gray-400">{messages.length} pesan masuk</p>
        </div>
      </div>

      {loading ? (
        <div className="flex justify-center py-16">
          <FiLoader className="text-blue-600 text-2xl animate-spin" />
        </div>
      ) : messages.length === 0 ? (
        <div className="text-center py-20">
          <div className="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <FiMail className="text-3xl text-gray-300" />
          </div>
          <h3 className="text-gray-500 font-medium mb-1">Belum ada pesan</h3>
          <p className="text-sm text-gray-400">Pesan dari formulir kontak akan muncul di sini</p>
        </div>
      ) : (
        <div className="space-y-4">
          {messages.map(msg => (
            <div
              key={msg.id}
              className="bg-white rounded-2xl border border-slate-200 p-5 hover:shadow-md transition"
            >
              <div className="flex items-start justify-between gap-4">
                {/* Left content */}
                <div className="flex gap-4 flex-1 min-w-0">
                  {/* Avatar */}
                  <div className="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span className="text-blue-600 font-semibold text-sm">
                      {msg.name?.charAt(0)?.toUpperCase() || '?'}
                    </span>
                  </div>

                  {/* Content */}
                  <div className="flex-1 min-w-0">
                    <div className="flex flex-wrap items-center gap-x-4 gap-y-1 mb-2">
                      <span className="flex items-center gap-1.5 text-sm font-semibold text-gray-800">
                        <FiUser className="text-xs text-gray-400" />
                        {msg.name}
                      </span>
                      <a
                        href={`mailto:${msg.email}`}
                        className="flex items-center gap-1.5 text-sm text-blue-600 hover:underline"
                      >
                        <FiMail className="text-xs" />
                        {msg.email}
                      </a>
                      <span className="flex items-center gap-1.5 text-xs text-gray-400">
                        <FiCalendar className="text-xs" />
                        {formatDate(msg.created_at)}
                      </span>
                    </div>

                    <div className="flex items-start gap-2">
                      <FiMessageSquare className="text-gray-300 text-sm mt-0.5 flex-shrink-0" />
                      <p className="text-sm text-gray-600 leading-relaxed">{msg.message}</p>
                    </div>
                  </div>
                </div>

                {/* Delete button */}
                <button
                  onClick={() => handleDelete(msg)}
                  className="p-2 rounded-lg hover:bg-red-50 text-red-400 hover:text-red-600 transition flex-shrink-0"
                  title="Hapus pesan"
                >
                  <FiTrash2 />
                </button>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}
