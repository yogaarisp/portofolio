'use client';

import { useEffect, useState } from 'react';
import { motion } from 'framer-motion';
import { FiBriefcase, FiAward, FiHeart, FiMapPin } from 'react-icons/fi';
import axios from 'axios';

const fadeUp = {
  hidden: { opacity: 0, y: 30 },
  visible: (i = 0) => ({
    opacity: 1,
    y: 0,
    transition: { delay: i * 0.15, duration: 0.6, ease: 'easeOut' }
  })
};

export default function About() {
  const [experiences, setExperiences] = useState([]);

  useEffect(() => {
    const fetchExp = async () => {
      try {
        const { data } = await axios.get(`${process.env.NEXT_PUBLIC_API_URL}/experiences`);
        if (data.success) setExperiences(data.data);
      } catch {}
    };
    fetchExp();
  }, []);

  const highlights = [
    {
      icon: FiBriefcase,
      title: 'Pengalaman',
      desc: 'Lebih dari 5 tahun di bidang web development dan IT infrastructure.',
      color: 'text-blue-600 bg-blue-100 dark:bg-blue-900/30'
    },
    {
      icon: FiAward,
      title: 'Keahlian',
      desc: 'Full stack developer yang juga menguasai network engineering dan IT support.',
      color: 'text-indigo-600 bg-indigo-100 dark:bg-indigo-900/30'
    },
    {
      icon: FiHeart,
      title: 'Passion',
      desc: 'Bersemangat menciptakan solusi teknologi yang berdampak nyata bagi bisnis dan masyarakat.',
      color: 'text-red-500 bg-red-100 dark:bg-red-900/30'
    }
  ];

  return (
    <section id="about" className="py-20 bg-gray-50 dark:bg-gray-800/30">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <motion.div
          className="text-center mb-16"
          initial="hidden"
          whileInView="visible"
          viewport={{ once: true }}
          variants={fadeUp}
        >
          <span className="text-blue-600 dark:text-blue-400 text-sm font-semibold tracking-widest uppercase">Who I Am</span>
          <h2 className="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mt-2">About Me</h2>
          <div className="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded-full" />
        </motion.div>

        <div className="grid lg:grid-cols-2 gap-16 items-start">
          {/* Bio */}
          <motion.div
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true }}
            variants={fadeUp}
          >
            <div className="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-4">
              <FiMapPin className="text-blue-600" />
              Semarang, Jawa Tengah, Indonesia
            </div>
            <h3 className="text-2xl font-bold text-gray-800 dark:text-white mb-4">
              Full Stack Developer &amp; IT Infrastructure Engineer
            </h3>
            <p className="text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
              Saya adalah Full Stack Developer dan IT Infrastructure Engineer dengan pengalaman lebih dari 5 tahun
              dalam membangun solusi digital dan infrastruktur IT. Berbasis di Semarang, Indonesia, saya telah
              menangani berbagai proyek mulai dari aplikasi web, sistem informasi, hingga infrastruktur jaringan perusahaan.
            </p>
            <p className="text-gray-600 dark:text-gray-300 leading-relaxed mb-8">
              Dengan latar belakang yang kuat di bidang teknologi informasi, saya mampu menjembatani kebutuhan bisnis
              dengan solusi teknis yang tepat, efisien, dan scalable. Saya percaya bahwa teknologi yang baik harus
              mudah digunakan dan memberikan nilai nyata bagi penggunanya.
            </p>

            {/* Highlight Cards */}
            <div className="space-y-4">
              {highlights.map(({ icon: Icon, title, desc, color }, i) => (
                <motion.div
                  key={title}
                  className="flex gap-4 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"
                  custom={i}
                  initial="hidden"
                  whileInView="visible"
                  viewport={{ once: true }}
                  variants={fadeUp}
                >
                  <div className={`w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 ${color}`}>
                    <Icon className="text-lg" />
                  </div>
                  <div>
                    <h4 className="font-semibold text-gray-800 dark:text-white text-sm">{title}</h4>
                    <p className="text-gray-500 dark:text-gray-400 text-sm mt-0.5">{desc}</p>
                  </div>
                </motion.div>
              ))}
            </div>
          </motion.div>

          {/* Experience Timeline */}
          <motion.div
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true }}
            variants={fadeUp}
            custom={1}
          >
            <h3 className="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center gap-2">
              <FiBriefcase className="text-blue-600" />
              Riwayat Pengalaman
            </h3>

            {experiences.length === 0 ? (
              <div className="space-y-4">
                {[...Array(3)].map((_, i) => (
                  <div key={i} className="h-24 bg-gray-200 dark:bg-gray-700 rounded-xl animate-pulse" />
                ))}
              </div>
            ) : (
              <div className="relative">
                {/* Timeline line */}
                <div className="absolute left-5 top-0 bottom-0 w-0.5 bg-blue-200 dark:bg-blue-900" />

                <div className="space-y-6">
                  {experiences.map((exp, i) => (
                    <motion.div
                      key={exp.id}
                      className="relative flex gap-6"
                      custom={i}
                      initial="hidden"
                      whileInView="visible"
                      viewport={{ once: true }}
                      variants={fadeUp}
                    >
                      {/* Dot */}
                      <div className="relative z-10 flex-shrink-0 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center shadow-md">
                        <FiBriefcase className="text-white text-sm" />
                      </div>

                      {/* Card */}
                      <div className="flex-1 bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 -mt-1">
                        <div className="flex flex-wrap items-start justify-between gap-2 mb-2">
                          <div>
                            <h4 className="font-semibold text-gray-800 dark:text-white">{exp.position}</h4>
                            <p className="text-blue-600 dark:text-blue-400 text-sm">{exp.company}</p>
                          </div>
                          <span className="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-2.5 py-1 rounded-full font-medium whitespace-nowrap">
                            {exp.year_range}
                          </span>
                        </div>
                        {exp.description && (
                          <p className="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">{exp.description}</p>
                        )}
                      </div>
                    </motion.div>
                  ))}
                </div>
              </div>
            )}
          </motion.div>
        </div>
      </div>
    </section>
  );
}
