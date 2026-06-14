'use client';

import { useState, useEffect } from 'react';
import { motion } from 'framer-motion';
import { FiDownload, FiMessageSquare, FiGithub, FiLinkedin } from 'react-icons/fi';
import axios from 'axios';

const ROLES = [
  'Full Stack Developer',
  'IT Infrastructure Engineer',
  'Network Technician',
  'IT Support Specialist'
];

export default function Hero() {
  const [settings, setSettings] = useState({
    profile_name: 'Yoga Aditya Pratama',
    profile_title: 'Full Stack Developer & IT Infrastructure',
    profile_motto: 'Building digital solutions that make a difference',
    profile_photo: null,
    profile_cv: null,
    social_github: 'https://github.com/yogaap',
    social_linkedin: 'https://linkedin.com/in/yogaap'
  });
  const [roleIndex, setRoleIndex] = useState(0);
  const [displayed, setDisplayed] = useState('');
  const [typing, setTyping] = useState(true);

  useEffect(() => {
    const fetchSettings = async () => {
      try {
        const { data } = await axios.get(`${process.env.NEXT_PUBLIC_API_URL}/settings`);
        if (data.success) setSettings(prev => ({ ...prev, ...data.data }));
      } catch {}
    };
    fetchSettings();
  }, []);

  // Typing animation
  useEffect(() => {
    const current = ROLES[roleIndex];
    let timeout;

    if (typing) {
      if (displayed.length < current.length) {
        timeout = setTimeout(() => setDisplayed(current.slice(0, displayed.length + 1)), 80);
      } else {
        timeout = setTimeout(() => setTyping(false), 2000);
      }
    } else {
      if (displayed.length > 0) {
        timeout = setTimeout(() => setDisplayed(displayed.slice(0, -1)), 40);
      } else {
        setRoleIndex((prev) => (prev + 1) % ROLES.length);
        setTyping(true);
      }
    }
    return () => clearTimeout(timeout);
  }, [displayed, typing, roleIndex]);

  const scrollToContact = (e) => {
    e.preventDefault();
    document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
  };

  return (
    <section
      id="home"
      className="min-h-screen relative flex items-center justify-center overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900"
    >
      {/* Background decorations */}
      <div className="absolute inset-0 overflow-hidden pointer-events-none">
        <div className="absolute top-1/4 left-1/4 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl" />
        <div className="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl" />
        <div className="absolute top-10 right-10 w-32 h-32 bg-blue-400/5 rounded-full blur-2xl" />
      </div>

      <div className="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div className="flex flex-col-reverse lg:flex-row items-center gap-16 lg:gap-20">
          {/* Text Content */}
          <motion.div
            className="flex-1 text-center lg:text-left"
            initial={{ opacity: 0, x: -40 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.7, ease: 'easeOut' }}
          >
            <motion.span
              className="inline-block text-blue-400 text-sm font-semibold tracking-widest uppercase mb-4 border border-blue-400/30 px-4 py-1.5 rounded-full"
              initial={{ opacity: 0, y: -10 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ delay: 0.2 }}
            >
              Welcome to my portfolio
            </motion.span>

            <h1 className="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
              Hi, I&apos;m{' '}
              <span className="text-blue-400">
                {settings.profile_name?.split(' ')[0] || 'Yoga'}
              </span>
            </h1>

            {/* Typing Role */}
            <div className="h-10 mb-4">
              <p className="text-xl sm:text-2xl text-blue-300 font-medium">
                {displayed}
                <span className="inline-block w-0.5 h-6 bg-blue-400 ml-0.5 animate-pulse align-middle" />
              </p>
            </div>

            <p className="text-gray-300 text-base sm:text-lg leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
              {settings.profile_motto}
            </p>

            {/* CTAs */}
            <div className="flex flex-wrap gap-4 justify-center lg:justify-start">
              <motion.a
                href={settings.profile_cv || '#'}
                download
                whileHover={{ scale: 1.03 }}
                whileTap={{ scale: 0.98 }}
                className="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-blue-900/30 transition-all duration-200"
              >
                <FiDownload />
                Download CV
              </motion.a>
              <motion.a
                href="#contact"
                onClick={scrollToContact}
                whileHover={{ scale: 1.03 }}
                whileTap={{ scale: 0.98 }}
                className="inline-flex items-center gap-2 bg-transparent border-2 border-blue-400/50 hover:border-blue-400 text-blue-300 hover:text-white font-semibold px-6 py-3 rounded-xl transition-all duration-200"
              >
                <FiMessageSquare />
                Contact Me
              </motion.a>
            </div>

            {/* Social links */}
            <div className="flex gap-4 mt-8 justify-center lg:justify-start">
              {settings.social_github && (
                <a
                  href={settings.social_github}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-gray-400 hover:text-white transition-colors"
                  aria-label="GitHub"
                >
                  <FiGithub className="text-xl" />
                </a>
              )}
              {settings.social_linkedin && (
                <a
                  href={settings.social_linkedin}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-gray-400 hover:text-white transition-colors"
                  aria-label="LinkedIn"
                >
                  <FiLinkedin className="text-xl" />
                </a>
              )}
            </div>
          </motion.div>

          {/* Profile Photo */}
          <motion.div
            className="flex-shrink-0"
            initial={{ opacity: 0, scale: 0.8 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.7, delay: 0.2, ease: 'easeOut' }}
          >
            <div className="relative">
              {/* Glow ring */}
              <div className="absolute inset-0 rounded-full bg-blue-500/20 blur-2xl scale-110" />
              {/* Ring border */}
              <div className="absolute inset-0 rounded-full border-2 border-blue-400/30 scale-105" />

              <div className="relative w-56 h-56 sm:w-72 sm:h-72 rounded-full overflow-hidden border-4 border-blue-500/50 shadow-2xl shadow-blue-900/50">
                {settings.profile_photo ? (
                  <img
                    src={settings.profile_photo}
                    alt={settings.profile_name}
                    className="w-full h-full object-cover"
                    style={{ objectPosition: 'center 20%' }}
                  />
                ) : (
                  <div className="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center">
                    <span className="text-6xl sm:text-7xl font-bold text-white/80 select-none">
                      {(settings.profile_name || 'Y').charAt(0)}
                    </span>
                  </div>
                )}
              </div>

              {/* Floating badge */}
              <motion.div
                className="absolute -bottom-2 -right-2 bg-white dark:bg-gray-800 rounded-2xl px-3 py-2 shadow-lg flex items-center gap-2"
                initial={{ scale: 0 }}
                animate={{ scale: 1 }}
                transition={{ delay: 0.8, type: 'spring' }}
              >
                <span className="text-lg">💻</span>
                <div>
                  <p className="text-xs font-semibold text-gray-800 dark:text-white">5+ Years</p>
                  <p className="text-xs text-gray-500">Experience</p>
                </div>
              </motion.div>
            </div>
          </motion.div>
        </div>

        {/* Scroll indicator */}
        <motion.div
          className="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2"
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          transition={{ delay: 1.5 }}
        >
          <p className="text-gray-500 text-xs tracking-widest uppercase">Scroll Down</p>
          <motion.div
            animate={{ y: [0, 6, 0] }}
            transition={{ repeat: Infinity, duration: 1.5 }}
            className="w-5 h-8 border-2 border-gray-500 rounded-full flex justify-center pt-1"
          >
            <div className="w-1 h-2 bg-blue-400 rounded-full" />
          </motion.div>
        </motion.div>
      </div>
    </section>
  );
}
