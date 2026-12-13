/**
 * Zeyvro PrestaShop Module
 *
 * @author    Zeyvro <admin@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/MIT  MIT License
 *
 * deliverydate.js v2.0.21 - cuenta atras hasta la hora de corte (Zeyvro Delivery Date)
 */
(function () {
    'use strict';

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function format(total) {
        var h = Math.floor(total / 3600);
        var m = Math.floor((total % 3600) / 60);
        var s = total % 60;
        return pad(h) + ':' + pad(m) + ':' + pad(s);
    }

    function tick() {
        var nodes = document.querySelectorAll('.dd-countdown[data-dd-seconds]');
        var now = Date.now();
        for (var i = 0; i < nodes.length; i++) {
            var el = nodes[i];
            if (!el.getAttribute('data-dd-end')) {
                el.setAttribute('data-dd-end', String(now + parseInt(el.getAttribute('data-dd-seconds'), 10) * 1000));
            }
            var left = Math.round((parseInt(el.getAttribute('data-dd-end'), 10) - now) / 1000);
            if (left <= 0) {
                if (el.parentNode) {
                    el.parentNode.removeChild(el);
                }
                continue;
            }
            var t = el.querySelector('.dd-countdown__time');
            if (t) {
                t.textContent = format(left);
            }
        }
    }

    function start() {
        tick();
        window.setInterval(tick, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
}());
