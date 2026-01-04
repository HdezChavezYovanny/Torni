import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import { aliases, mdi } from 'vuetify/iconsets/mdi'

export const vuetify = createVuetify({
    theme: {
        defaultTheme: 'lightTheme',
        themes: {
            lightTheme: {
                dark: false,
                colors: {
                    primary: '#1976d2',
                    secondary: '#424242',
                    accent: '#f59e0b',

                    success: '#16a34a',
                    warning: '#f97316',
                    error: '#DC2626',
                    info: '#2563EB',

                    background: '#f8fafc',
                    surface: '#ffffff',

                    
                },
            },
            darkTheme: {
                dark: true,
                colors: {
                    primary: '#60A5FA',
                    secondary: '#38BDF8',
                    accent: '#FBBF24',
                    

                    background: '#0F172A',
                    surface: '#020617',
                }
            }
        }
    }
})