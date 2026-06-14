'use client';

import { motion, useInView } from 'framer-motion';
import { useRef } from 'react';

const SKILLS_DATA = [
  {
    category: 'Frontend',
    color: 'blue',
    skills: [
      { name: 'React / Next.js', level: 85 },
      { name: 'HTML & CSS', level: 92 },
      { name: 'Tailwind CSS', level: 88 },
      { name: 'JavaScript / TypeScript', level: 80 },
      { name: 'Vue.js', level: 70 }
    ]
  },
  {
    category: 'Backend',
    color: 'indigo',
    skills: [
      { name: 'Node.js / Express', level: 82 },
      { name: 'PHP / Laravel', level: 85 },
      { name: 'MySQL / MariaDB', level: 88 },
      { name: 'REST API Design', level: 84 },
      { name: 'Redis', level: 65 }
    ]
  },
  {
    category: 'Infrastructure',
    color: 'violet',
    skills: [
      { name: 'Linux (Ubuntu/CentOS)', level: 87 },
      { name: 'Docker / Docker Compose', level: 78 },
      { name: 'Nginx / Apache', level: 85 },
      { name: 'MikroTik / Cisco', level: 80 },
      { name: 'VPN (WireGuard/OpenVPN)', level: 75 }
    ]
  },
  {
    category: 'IT Support',
    color: 'sky',
    skills: [
      { name: 'Hardware Troubleshooting', level: 90 },
      { name: 'Windows Server & AD', level: 82 },
      { name: 'Network Cabling (Cat5/6)', level: 88 },
      { name: 'Backup & Recovery', level: 85 },
      { name: 'Remote Support', level: 92 }
    ]
  }
];

const STATS = [
  { value: '5+', label: 'Years Experience' },
  { value: '50+', label: 'Projects Completed' },
  { value: '30+', label: 'Happy Clients' },
  { value: '24/7', label: 'Support Available' }
];

const colorMap = {
  blue: {
    bar: 'bg-blue-600',
    light: 'bg-blue-100 dark:bg-blue-900/30',
    text: 'text-blue-600 dark:text-blue-400',
    header: 'border-blue-600'
  },
  indigo: {
    bar: 'bg-indigo-600',
    light: 'bg-indigo-100 dark:bg-indigo-900/30',
    text: 'text-indigo-600 dark:text-indigo-400',
    header: 'border-indigo-600'
  },
  violet: {
    bar: 'bg-violet-600',
    light: 'bg-violet-100 dark:bg-violet-900/30',
    text: 'text-violet-600 dark:text-violet-400',
    header: 'border-violet-600'
  },
  sky: {
    bar: 'bg-sky-600',
    light: 'bg-sky-100 dark:bg-sky-900/30',
    text: 'text-sky-600 dark:text-sky-400',
    header: 'border-sky-600'
  }
};

function SkillBar({ name, level, color, index }) {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true });
  const c = colorMap[color];

  return (
    <div ref={ref} className="mb-4">
      <div className="flex justify-between items-center mb-1.5">
        <span className="text-sm text-gray-700 dark:text-gray-300">{name}</span>
        <span className={`text-xs font-semibold ${c.text}`}>{level}%</span>
      </div>
      <div className="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
        <motion.div
          className={`h-full ${c.bar} rounded-full`}
          initial={{ width: 0 }}
          animate={isInView ? { width: `${level}%` } : { width: 0 }}
          transition={{ duration: 0.8, delay: index * 0.1, ease: 'easeOut' }}
        />
      </div>
    </div>
  );
}

export default function Skills() {
  return (
    <section id="skills" className="py-20 bg-white dark:bg-gray-900">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <motion.div
          className="text-center mb-16"
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6 }}
        >
          <span className="text-blue-600 dark:text-blue-400 text-sm font-semibold tracking-widest uppercase">What I Know</span>
          <h2 className="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mt-2">Skills &amp; Expertise</h2>
          <div className="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded-full" />
        </motion.div>

        {/* Skill Categories Grid */}
        <div className="grid sm:grid-cols-2 gap-6 mb-16">
          {SKILLS_DATA.map((cat, catIdx) => {
            const c = colorMap[cat.color];
            return (
              <motion.div
                key={cat.category}
                className="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700"
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: catIdx * 0.1, duration: 0.5 }}
              >
                <div className="flex items-center gap-3 mb-5">
                  <div className={`w-8 h-8 rounded-lg ${c.light} flex items-center justify-center`}>
                    <div className={`w-3 h-3 rounded-full ${c.bar}`} />
                  </div>
                  <h3 className={`font-bold text-gray-800 dark:text-white text-lg border-l-4 pl-3 ${c.header}`}>
                    {cat.category}
                  </h3>
                </div>
                {cat.skills.map((skill, i) => (
                  <SkillBar
                    key={skill.name}
                    name={skill.name}
                    level={skill.level}
                    color={cat.color}
                    index={i}
                  />
                ))}
              </motion.div>
            );
          })}
        </div>

        {/* Stats Section */}
        <motion.div
          className="grid grid-cols-2 sm:grid-cols-4 gap-6"
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6 }}
        >
          {STATS.map(({ value, label }, i) => (
            <motion.div
              key={label}
              className="text-center bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl p-6 text-white shadow-lg"
              initial={{ opacity: 0, scale: 0.8 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              transition={{ delay: i * 0.1, duration: 0.5 }}
              whileHover={{ scale: 1.05 }}
            >
              <p className="text-3xl sm:text-4xl font-bold mb-1">{value}</p>
              <p className="text-blue-200 text-sm">{label}</p>
            </motion.div>
          ))}
        </motion.div>
      </div>
    </section>
  );
}
