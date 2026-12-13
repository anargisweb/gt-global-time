(function () {
    'use strict';

    function startClocks() {
        if (typeof Intl === 'undefined' || !Intl.DateTimeFormat || !document.querySelector('.gt-city-time')) {
            return;
        }

        var formatters = Object.create(null);
        var timer;

        function updateClocks() {
            window.clearTimeout(timer);

            if (document.hidden) {
                return;
            }

            var now = new Date();
            var cityTimes = document.querySelectorAll('.gt-city-time[data-timezone]');

            cityTimes.forEach(function (element) {
                var timezone = element.getAttribute('data-timezone');
                var timeElement = element.querySelector('.gt-time');

                if (!timeElement) {
                    return;
                }

                if (!(timezone in formatters)) {
                    try {
                        formatters[timezone] = new Intl.DateTimeFormat('en-GB', {
                            hour: '2-digit',
                            minute: '2-digit',
                            hourCycle: 'h23',
                            timeZone: timezone
                        });
                    } catch (error) {
                        // Keep the server-rendered time if this browser lacks a timezone.
                        formatters[timezone] = null;
                    }
                }

                if (formatters[timezone]) {
                    var time = formatters[timezone].format(now);
                    timeElement.textContent = time;
                    timeElement.setAttribute('datetime', time);
                }
            });

            // Recalculate after every update so delayed timers never accumulate drift.
            timer = window.setTimeout(updateClocks, 60000 - (Date.now() % 60000));
        }

        document.addEventListener('visibilitychange', updateClocks);
        window.addEventListener('pageshow', updateClocks);
        updateClocks();
    }

    // Also support shortcodes whose script is printed after DOMContentLoaded.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startClocks, { once: true });
    } else {
        startClocks();
    }
}());
