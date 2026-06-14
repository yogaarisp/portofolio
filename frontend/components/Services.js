'use client';

import { useEffect, useState } from 'react';
import { motion } from 'framer-motion';
import { FiCode, FiServer, FiWifi, FiTool, FiLoader } from 'react-icons/fi';
import axios from 'axios';

const iconMap = {
  code: FiCode,
  server: FiServer,
  network: FiWifi,
  tool: FiTool
};

const iconColorMap = {
  code: 'text-blue-600 bg-blue-100 dark:bg-blue-900/30',
  server: 'text-indigo-600 bg-indigo-100 dark:bg-indigo-900/30',
  network: 'text-violet-600 bg-violet-100 dark:bg-violet-900/30',
  tool: 'text-sky-600 bg-sky-100 dark:bg-sky-900/30'
};

export default function Services() {
  const [services, setServices] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchServices = async () => {
      try {
        const { data } = await axios.get(`${process.env.NEXT_PUBLIC_API_URL}/services`);
        if (data.success) setServices(data.data);
      } catch {
        setServices([]);
      } finally {
        setLoading(false);
      }
    };
    fetchServices();
  }, []);

  return (
    <section id="services" className="py-20 bg-white dark:bg-gray-900">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <motion.div
          className="text-center mb-16"
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6 }}
        >
          <span className="text-blue-600 dark:text-blue-400 text-sm font-semibold tracking-widest uppercase">What I Offer</span>
          <h2 className="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mt-2">Services</h2>
          <div className="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded-full" />
          <p className="text-gray-500 dark:text-gray-400 mt-4 max-w-xl mx-auto">
            Saya menyediakan berbagai layanan teknologi untuk membantu bisnis Anda berkembang di era digital.
          </p>
        </motion.div>

        {loading && (
          <div className="flex justify-center py-20">
            <FiLoader className="text-blue-600 text-3xl animate-spin" />
          </div>
        )}

        {!loading && (
          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {services.map((service, i) => {
              const Icon = iconMap[service.icon] || FiCode;
              const colorClass = iconColorMap[service.icon] || iconColorMap.code;

              return (
                <motion.div
                  key={service.id}
                  className="group bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
                  initial={{ opacity: 0, y: 30 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: i * 0.1, duration: 0.5 }}
                >
                  {/* Icon */}
                  <div className={`w-12 h-12 rounded-xl flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 ${colorClass}`}>
                    <Icon className="text-xl" />
                  </div>

                  <h3 className="font-bold text-gray-800 dark:text-white mb-2 text-base">{service.title}</h3>
                  <p className="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{service.description}</p>
                </motion.div>
              );
            })}
          </div>
        )}

        {!loading && services.length === 0 && (
          <div className="text-center py-20 text-gray-400">
            Belum ada layanan tersedia.
          </div>
        )}
      </div>
    </section>
  );
}
