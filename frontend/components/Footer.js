'use client';

import { FiGithub, FiLinkedin, FiInstagram, FiMail, FiArrowUp } from 'react-icons/fi';

const socials = [
  { icon: FiGithub, href: 'https://github.com/yogaap', label: 'GitHub' },
  { icon: FiLinkedin, href: 'https://linkedin.com/in/yogaap', label: 'LinkedIn' },
  { icon: FiInstagram, href: 'https://instagram.com/yoga.ap', label: 'Instagram' },
  { icon: FiMail, href: 'mailto:yoga99se@gmail.com', label: 'Email' }
];

const navLinks = [
  { href: '#home', label: 'Home' },
  { href: '#about', label: 'About' },
  { href: '#skills', label: 'Skills' },
  { href: '#portfolio', label: 'Portfolio' },
  { href: '#services', label: 'Services' },
  { href: '#contact', label: 'Contact' }
];

export default function Footer() {
  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <footer className="bg-gray-900 text-gray-300">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-10">
          {/* Brand */}
          <div>
            <h3 className="text-2xl font-bold text-white mb-3">
              Yoga<span className="text-blue-400">.AP</span>
            </h3>
            <p className="text-sm text-gray-400 leading-relaxed">
              Full Stack Developer & IT Infrastructure Engineer berbasis di Semarang, Indonesia.
              Siap membantu mewujudkan solusi digital terbaik untuk bisnis Anda.
            </p>
            {/* Social Links */}
            <div className="flex gap-3 mt-5">
              {socials.map(({ icon: Icon, href, label }) => (
                <a
                  key={label}
                  href={href}
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label={label}
                  className="w-9 h-9 rounded-lg bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-all duration-200 group"
                >
                  <Icon className="text-gray-400 group-hover:text-white transition-colors" />
                </a>
              ))}
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h4 className="text-white font-semibold mb-4">Quick Links</h4>
            <ul className="space-y-2">
              {navLinks.map(({ href, label }) => (
                <li key={href}>
                  <a
                    href={href}
                    className="text-sm text-gray-400 hover:text-blue-400 transition-colors"
                  >
                    {label}
                  </a>
                </li>
              ))}
            </ul>
          </div>

          {/* Contact */}
          <div>
            <h4 className="text-white font-semibold mb-4">Kontak</h4>
            <ul className="space-y-2 text-sm text-gray-400">
              <li>
                <span className="text-gray-500">Email:</span>{' '}
                <a href="mailto:yoga99se@gmail.com" className="hover:text-blue-400 transition-colors">
                  yoga99se@gmail.com
                </a>
              </li>
              <li>
                <span className="text-gray-500">WhatsApp:</span>{' '}
                <a href="https://wa.me/6285799410169" target="_blank" rel="noopener noreferrer" className="hover:text-blue-400 transition-colors">
                  +62 857-9941-0169
                </a>
              </li>
              <li>
                <span className="text-gray-500">Lokasi:</span> Semarang, Jawa Tengah
              </li>
            </ul>
          </div>
        </div>

        {/* Bottom */}
        <div className="border-t border-gray-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
          <p className="text-xs text-gray-500">
            &copy; {new Date().getFullYear()} Yoga A.P. All rights reserved.
          </p>
          <button
            onClick={scrollToTop}
            className="w-8 h-8 bg-blue-600 hover:bg-blue-500 text-white rounded-lg flex items-center justify-center transition"
            aria-label="Back to top"
          >
            <FiArrowUp className="text-sm" />
          </button>
        </div>
      </div>
    </footer>
  );
}
