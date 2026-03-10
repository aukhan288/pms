import './bootstrap';

import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

import $ from 'jquery';
window.$ = window.jQuery = $;
import select2 from 'select2';
select2($);
// Select2
import Swal from 'sweetalert2';
window.Swal = Swal;
import 'select2/dist/js/select2.full.min.js';
import 'select2/dist/css/select2.min.css';

// DataTables
import 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';

document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        isExpanded: true,
        isHovered: false,
        isMobileOpen: false,
        setHovered(value) {
            this.isHovered = value;
        },
        setMobileOpen(value) {
            this.isMobileOpen = value;
        }
    });
});

window.enableNotifications = function () {
    if (!("Notification" in window)) {
        alert("Notifications not supported in this browser");
        return;
    }

    Notification.requestPermission().then(permission => {
        if (permission === "granted") {
            new Notification("Notifications Enabled", {
                body: "You will now receive notifications",
                icon: "/favicon.ico"
            });
        }
    });
};

window.showNotification = function (title, body) {
    if (Notification.permission === "granted") {
        new Notification(title, {
            body: body,
            icon: "/favicon.ico"
        });
    }
};
