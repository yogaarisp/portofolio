'use client';

import { useEffect, useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { FiExternalLink, FiGithub, FiLoader } from 'react-icons/fi';
import axios from 'axios';

const CATEGORIES = ['All', 'Web Development', 'Infrastructure', 'Service'];

const categoryColors = {
  'Web Development': 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
  'Infrastructure': 'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300',
  'Service': 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300'
};

const statusColors = {
  'Completed': 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
  'In Progress': 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
  'Maintenance': 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300'
};

export default function Portfolio() {
  const [projects, setProjects] = useState([]);
  const [filtered, setFiltered] = useState([]);
  const [activeFilter, setActiveFilter] = useState('All');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchProjects = async () => {
      try {
        const { data } = await axios.get(`${process.env.NEXT_PUBLIC_API_URL}/projects`);
        if (data.success) {
          setProjects(data.data);
          setFiltered(data.data);
        }
      } catch {
        setProjects([]);
        setFiltered([]);
      } finally {
        setLoading(false);
      }
    };
    fetchProjects();
  }, []);

  const handleFilter = (cat) => {
    setActiveFilter(cat);
    if (cat === 'All') {
      setFiltered(projects);
    } else {
      setFiltered(projects.filter(p => p.category === cat));
    }
  };

  const getTechChips = (techStack) => {
    if (!techStack) return [];
    return techStack.split(',').map(t => t.trim()).filter(Boolean);
  };

  return (
    <section id="portfolio" className="py-20 bg-gray-50 dark:bg-gray-800/30">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <motion.div
          className="text-center mb-12"
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          transition={{ duration: 0.6 }}
        >
          <span className="text-blue-600 dark:text-blue-400 text-sm font-semibold tracking-widest uppercase">My Work</span>
          <h2 className="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mt-2">Portfolio</h2>
          <div className="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded-full" />
        </motion.div>

        {/* Filter Buttons */}
        <motion.div
          className="flex flex-wrap gap-3 justify-center mb-10"
          initial={{ opacity: 0 }}
          whileInView={{ opacity: 1 }}
          viewport={{ once: true }}
          transition={{ delay: 0.2 }}
        >
          {CATEGORIES.map(cat => (
            <button
              key={cat}
              onClick={() => handleFilter(cat)}
              className={`px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 ${
                activeFilter === cat
                  ? 'bg-blue-600 text-white shadow-md shadow-blue-200 dark:shadow-blue-900'
                  : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-blue-400 hover:text-blue-600'
              }`}
            >
              {cat}
            </button>
          ))}
        </motion.div>

        {/* Loading */}
        {loading && (
          <div className="flex justify-center items-center py-20">
            <FiLoader className="text-blue-600 text-3xl animate-spin" />
          </div>
        )}

        {/* Projects Grid */}
        {!loading && (
          <motion.div
            layout
            className="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"
          >
            <AnimatePresence>
              {filtered.map((project, i) => (
                <motion.div
                  key={project.id}
                  layout
                  initial={{ opacity: 0, scale: 0.9 }}
                  animate={{ opacity: 1, scale: 1 }}
                  exit={{ opacity: 0, scale: 0.9 }}
                  transition={{ duration: 0.3, delay: i * 0.05 }}
                  className="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col"
                >
                  {/* Image / Placeholder */}
                  <div className="h-44 bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-700 dark:to-gray-600 relative overflow-hidden">
                    {project.image_url ? (
                      <img
                        src={project.image_url}
                        alt={project.title}
                        className="w-full h-full object-cover"
                      />
                    ) : (
                      <div className="w-full h-full flex items-center justify-center">
                        <span className="text-5xl font-bold text-blue-200 dark:text-gray-500 select-none">
                          {project.title?.charAt(0)}
                        </span>
                      </div>
                    )}
                    {/* Category badge */}
                    <span className={`absolute top-3 left-3 text-xs font-medium px-2.5 py-1 rounded-full ${categoryColors[project.category] || ''}`}>
                      {project.category}
                    </span>
                    {project.featured && (
                      <span className="absolute top-3 right-3 text-xs font-medium px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">
                        ⭐ Featured
                      </span>
                    )}
                  </div>

                  {/* Content */}
                  <div className="p-5 flex flex-col flex-1">
                    <div className="flex items-start justify-between gap-2 mb-2">
                      <h3 className="font-bold text-gray-800 dark:text-white text-base leading-snug">{project.title}</h3>
                      <span className={`text-xs px-2 py-0.5 rounded-full whitespace-nowrap flex-shrink-0 ${statusColors[project.status] || ''}`}>
                        {project.status}
                      </span>
                    </div>

                    {project.client_name && (
                      <p className="text-xs text-gray-400 mb-2">Client: {project.client_name}</p>
                    )}

                    <p className="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-4 line-clamp-3 flex-1">
                      {project.description}
                    </p>

                    {/* Tech Stack Chips */}
                    {project.tech_stack && (
                      <div className="flex flex-wrap gap-1.5 mb-4">
                        {getTechChips(project.tech_stack).slice(0, 4).map(tech => (
                          <span
                            key={tech}
                            className="text-xs bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-0.5 rounded-md"
                          >
                            {tech}
                          </span>
                        ))}
                        {getTechChips(project.tech_stack).length > 4 && (
                          <span className="text-xs text-gray-400">+{getTechChips(project.tech_stack).length - 4}</span>
                        )}
                      </div>
                    )}

                    {/* Links */}
                    <div className="flex gap-3 mt-auto">
                      {project.project_url && (
                        <a
                          href={project.project_url}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="inline-flex items-center gap-1.5 text-sm text-blue-600 dark:text-blue-400 hover:underline font-medium"
                        >
                          <FiExternalLink className="text-xs" />
                          View Project
                        </a>
                      )}
                      {project.github_url && (
                        <a
                          href={project.github_url}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 dark:hover:text-white"
                        >
                          <FiGithub className="text-xs" />
                          GitHub
                        </a>
                      )}
                    </div>
                  </div>
                </motion.div>
              ))}
            </AnimatePresence>
          </motion.div>
        )}

        {!loading && filtered.length === 0 && (
          <div className="text-center py-20 text-gray-400">
            <p className="text-lg">Belum ada proyek untuk kategori ini.</p>
          </div>
        )}
      </div>
    </section>
  );
}
