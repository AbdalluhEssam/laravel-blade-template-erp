/**
 * SG Platform — ApexCharts Manager
 * Handles chart initialization with dark mode, RTL, and responsive support
 */

import ApexCharts from 'apexcharts';

// Make ApexCharts globally available for Alpine components
window.ApexCharts = ApexCharts;

/**
 * Get current theme colors based on document class
 */
function getThemeColors() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        foreground:       isDark ? 'hsl(210 40% 98%)' : 'hsl(224 71% 4%)',
        mutedForeground:  isDark ? 'hsl(215 20% 65%)' : 'hsl(220 9% 46%)',
        border:           isDark ? 'hsl(217 33% 17%)' : 'hsl(220 13% 91%)',
        card:             isDark ? 'hsl(222 40% 9%)'  : 'hsl(0 0% 100%)',
        popover:          isDark ? 'hsl(222 40% 11%)' : 'hsl(0 0% 100%)',
        primary:          isDark ? 'hsl(217 91% 60%)' : 'hsl(221 83% 53%)',
        success:          'hsl(142 71% 45%)',
        warning:          isDark ? 'hsl(25 90% 55%)' : 'hsl(25 95% 53%)',
        destructive:      isDark ? 'hsl(0 63% 50%)'  : 'hsl(0 84% 60%)',
        chart1:           isDark ? 'hsl(217 91% 60%)' : 'hsl(221 83% 53%)',
        chart2:           'hsl(142 71% 45%)',
        chart3:           isDark ? 'hsl(25 90% 55%)'  : 'hsl(25 95% 53%)',
        chart4:           'hsl(262 83% 58%)',
        chart5:           isDark ? 'hsl(0 63% 50%)'   : 'hsl(0 84% 60%)',
    };
}

/**
 * Get RTL direction
 */
function isRtl() {
    return document.documentElement.getAttribute('dir') === 'rtl';
}

/**
 * Common chart defaults
 */
function getBaseOptions() {
    const colors = getThemeColors();
    const rtl = isRtl();

    return {
        chart: {
            background: 'transparent',
            fontFamily: rtl
                ? "'Cairo', 'Inter', ui-sans-serif, system-ui"
                : "'Inter', ui-sans-serif, system-ui",
            toolbar: { show: false },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 600,
            },
        },
        theme: {
            mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
        },
        grid: {
            borderColor: colors.border,
            strokeDashArray: 3,
            xaxis: { lines: { show: false } },
            yaxis: { lines: { show: true } },
        },
        tooltip: {
            theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
            style: { fontSize: '12px', fontFamily: 'inherit' },
        },
        xaxis: {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { colors: colors.mutedForeground, fontSize: '11px' },
            },
        },
        yaxis: {
            labels: {
                style: { colors: colors.mutedForeground, fontSize: '11px' },
                offsetX: rtl ? 10 : 0,
            },
        },
        legend: {
            position: 'bottom',
            horizontalAlign: rtl ? 'right' : 'left',
            fontSize: '12px',
            labels: { colors: colors.mutedForeground },
            markers: { width: 10, height: 10, radius: 5 },
        },
    };
}

/**
 * Initialize Revenue Area Chart
 */
function initRevenueChart(selector, data, labels) {
    const colors = getThemeColors();
    const el = document.querySelector(selector);
    if (!el) return null;

    const options = {
        ...getBaseOptions(),
        chart: {
            ...getBaseOptions().chart,
            type: 'area',
            height: 320,
            sparkline: { enabled: false },
        },
        series: [
            {
                name: el.dataset.labelRevenue || 'Revenue',
                data: data.revenue || [],
            },
            {
                name: el.dataset.labelProfit || 'Profit',
                data: data.profit || [],
            },
        ],
        labels: labels || [],
        colors: [colors.chart1, colors.chart2],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.15,
                opacityTo: 0.01,
                stops: [0, 95, 100],
            },
        },
        stroke: {
            curve: 'smooth',
            width: 2,
        },
        dataLabels: { enabled: false },
        xaxis: {
            ...getBaseOptions().xaxis,
            categories: labels || [],
        },
        yaxis: {
            ...getBaseOptions().yaxis,
            labels: {
                ...getBaseOptions().yaxis.labels,
                formatter: (val) => `${(val / 1000).toFixed(0)}K`,
            },
        },
        tooltip: {
            ...getBaseOptions().tooltip,
            y: {
                formatter: (val) => {
                    const currency = el.dataset.currency || 'EGP';
                    return `${currency} ${val.toLocaleString()}`;
                },
            },
        },
    };

    const chart = new ApexCharts(el, options);
    chart.render();
    return chart;
}

/**
 * Initialize Company Performance Donut Chart
 */
function initDonutChart(selector, data) {
    const el = document.querySelector(selector);
    if (!el) return null;

    const options = {
        ...getBaseOptions(),
        chart: {
            ...getBaseOptions().chart,
            type: 'donut',
            height: 240,
        },
        series: data.map(d => d.value),
        labels: data.map(d => d.name),
        colors: data.map(d => d.color),
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '12px',
                            color: getThemeColors().mutedForeground,
                            formatter: () => '100%',
                        },
                    },
                },
            },
        },
        dataLabels: { enabled: false },
        legend: {
            ...getBaseOptions().legend,
            position: 'bottom',
        },
        tooltip: {
            ...getBaseOptions().tooltip,
            y: { formatter: (val) => `${val}%` },
        },
    };

    const chart = new ApexCharts(el, options);
    chart.render();
    return chart;
}

/**
 * Re-render all charts on theme change
 */
const activeCharts = new Map();

function refreshChartsTheme() {
    activeCharts.forEach((chart, key) => {
        const isDark = document.documentElement.classList.contains('dark');
        chart.updateOptions({
            theme: { mode: isDark ? 'dark' : 'light' },
        });
    });
}

// Watch for theme changes
const themeObserver = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        if (mutation.attributeName === 'class') {
            refreshChartsTheme();
        }
    });
});
themeObserver.observe(document.documentElement, { attributes: true });

// Expose globally for use in Blade Alpine components
window.sgCharts = {
    initRevenueChart,
    initDonutChart,
    getThemeColors,
    activeCharts,
};

// Auto-initialize charts from data attributes
document.addEventListener('DOMContentLoaded', () => {
    // Revenue chart
    const revenueEl = document.querySelector('[data-chart="revenue"]');
    if (revenueEl) {
        try {
            const data = JSON.parse(revenueEl.dataset.series || '{}');
            const labels = JSON.parse(revenueEl.dataset.labels || '[]');
            const chart = initRevenueChart('[data-chart="revenue"]', data, labels);
            if (chart) activeCharts.set('revenue', chart);
        } catch(e) { console.warn('Revenue chart data error', e); }
    }

    // Donut chart
    const donutEl = document.querySelector('[data-chart="donut"]');
    if (donutEl) {
        try {
            const data = JSON.parse(donutEl.dataset.series || '[]');
            const chart = initDonutChart('[data-chart="donut"]', data);
            if (chart) activeCharts.set('donut', chart);
        } catch(e) { console.warn('Donut chart data error', e); }
    }
});
