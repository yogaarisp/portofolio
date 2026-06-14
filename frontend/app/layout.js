import './globals.css';
import { ThemeProvider } from '@/context/ThemeContext';
import ConditionalLayout from '@/components/ConditionalLayout';

export const metadata = {
  title: 'Yoga A.P. - Full Stack Developer & IT Infrastructure',
  description: 'Portfolio of Yoga Aditya Pratama - Full Stack Developer, IT Infrastructure Engineer, and IT Support based in Semarang, Indonesia.',
  keywords: 'full stack developer, IT support, infrastructure, web development, Semarang'
};

export default function RootLayout({ children }) {
  return (
    <html lang="id" suppressHydrationWarning>
      <body>
        <ThemeProvider>
          <ConditionalLayout>
            {children}
          </ConditionalLayout>
        </ThemeProvider>
      </body>
    </html>
  );
}
