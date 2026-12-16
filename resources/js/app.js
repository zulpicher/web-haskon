import Alpine from 'alpinejs';
import bukuKas from './modules/buku-kas';
import taskManager from './modules/task';
import dailyReport from './modules/daily-report';

window.Alpine = Alpine;
Alpine.data('bukuKas', bukuKas);
Alpine.data('taskManager', taskManager);
Alpine.data('dailyReport', dailyReport);
Alpine.start();