import './bootstrap';

import { createUpload } from '@mux/upchunk'

// import {Alpine, Livewire} from '../../vendor/livewire/livewire/dist/livewire.esm.js'

window.createUpload = createUpload

// Alpine.directive('uploader', (el, { expression }, { evaluate }) => {
//     console.log('el', el)
//     console.log('expression', expression)
//
//     //let getThingToLog = evaluateLater(expression)
// })
