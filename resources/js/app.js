import registerRentalDateRange from './rental-date-range';
import Alpine from 'alpinejs';
import { createIcons, CalendarDays, CalendarX, CarFront, Check, ChevronDown, ChevronLeft, ChevronRight, Eye, Pencil, Plus, ListFilter, CircleAlert, CircleCheck, CircleHelp, ClipboardList, Clock3, Info, KeyRound, LayoutDashboard, LoaderCircle, MapPin, Moon, Receipt, RotateCcw, Search, Sparkles, Sun, TriangleAlert, UserRound, X } from 'lucide';
import { designTokens } from './generated/tokens';

window.Alpine = Alpine;
window.designTokens = designTokens;

const applyTheme = (choice) => {
    const resolved = choice === 'system'
        ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
        : choice;
    document.documentElement.dataset.theme = resolved;
    document.documentElement.style.colorScheme = resolved;
};

Alpine.store('theme', {
    choice: localStorage.getItem('prairie-theme') || 'system',
    init() {
        applyTheme(this.choice);
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            if (this.choice === 'system') applyTheme('system');
        });
    },
    set(choice) {
        this.choice = choice;
        localStorage.setItem('prairie-theme', choice);
        applyTheme(choice);
    },
});

registerRentalDateRange(Alpine);
Alpine.start();
const refreshIcons = () => createIcons({ icons: { CalendarDays, CalendarX, CarFront, Check, ChevronDown, ChevronLeft, ChevronRight, Eye, Pencil, Plus, ListFilter, CircleAlert, CircleCheck, CircleHelp, ClipboardList, Clock3, Info, KeyRound, LayoutDashboard, LoaderCircle, MapPin, Moon, Receipt, RotateCcw, Search, Sparkles, Sun, TriangleAlert, UserRound, X } });
refreshIcons();
document.addEventListener('office:reservations-rendered', refreshIcons);
