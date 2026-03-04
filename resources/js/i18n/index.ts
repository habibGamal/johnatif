import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import LanguageDetector from 'i18next-browser-languagedetector';
import HttpBackend from 'i18next-http-backend';
import { initializeLanguageAndDirection } from '../utils/languageUtils';

i18n
  .use(HttpBackend)
  .use(LanguageDetector)
  .use(initReactI18next)
  .init({
    fallbackLng: 'en',
    supportedLngs: ['en', 'ar'],
    debug: false,

    backend: {
      loadPath: '/locales/{{lng}}/translation.json',
    },

    interpolation: {
      escapeValue: false, // React already does escaping
    },

    detection: {
      order: ['localStorage', 'navigator', 'htmlTag'],
      caches: ['localStorage'],
    },
  });

// Initialize direction and lang attribute on startup
i18n.on('initialized', () => {
  initializeLanguageAndDirection(i18n.language);
});

// Update direction when language changes
i18n.on('languageChanged', (lng) => {
  initializeLanguageAndDirection(lng);
});

export default i18n;
