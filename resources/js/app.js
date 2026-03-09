import './bootstrap';

import { initTaskCompletionHandlers } from './tasks';

import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.start()

initTaskCompletionHandlers()
