@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "'Google Sans Flex', 'Zain', sans-serif";
            Chart.defaults.color = '#6b7280';
            Chart.defaults.plugins.tooltip.backgroundColor = '#111827';
            Chart.defaults.plugins.tooltip.titleColor = '#f9fafb';
            Chart.defaults.plugins.tooltip.bodyColor = '#d1d5db';
            Chart.defaults.plugins.tooltip.padding = 12;
            Chart.defaults.plugins.tooltip.cornerRadius = 10;
            Chart.defaults.plugins.tooltip.boxPadding = 4;
            Chart.defaults.plugins.tooltip.titleFont = {weight: '700'};

            const palette = ['#1B4332', '#2C634D', '#3F7D63', '#5F9A7F', '#8FBCA5', '#E08520', '#C0392B', '#6B7280'];
            const data = @json($charts);
            const gridColor = '#f3f4f6';
            const nf = (v) => Number(v).toLocaleString(undefined, {maximumFractionDigits: 2});
            const fmtSAR = (v) => nf(v) + ' SAR';

            // ---- Doughnut center-total plugin ----
            const centerText = {
                id: 'centerText',
                afterDraw(chart, args, opts) {
                    if (!opts?.display) return;
                    const meta = chart.getDatasetMeta(0);
                    if (!meta || !meta.data.length) return;
                    const arc = meta.data[0];
                    const total = chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                    const c = chart.ctx;
                    c.save();
                    c.textAlign = 'center';
                    c.textBaseline = 'middle';
                    c.font = "700 24px 'Google Sans Flex', 'Zain', sans-serif";
                    c.fillStyle = '#111827';
                    c.fillText(nf(total), arc.x, arc.y - 5);
                    c.font = "500 11px 'Google Sans Flex', 'Zain', sans-serif";
                    c.fillStyle = '#9ca3af';
                    c.fillText('total', arc.x, arc.y + 15);
                    c.restore();
                },
            };
            Chart.register(centerText);

            const barColors = (values) => {
                const max = Math.max(...values);
                return values.map((v) => (v === max ? '#E08520' : 'rgba(44,99,77,0.85)'));
            };

            const renderDoughnut = (el, chart) => {
                const ds = chart.datasets[0];
                const total = ds.values.reduce((a, b) => a + b, 0);
                return new Chart(el, {
                    type: 'doughnut',
                    data: {
                        labels: chart.labels,
                        datasets: [{
                            data: ds.values,
                            backgroundColor: palette.slice(0, ds.values.length),
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            borderRadius: 6,
                            spacing: 3,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            centerText: {display: true},
                            legend: {position: 'bottom', labels: {usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 12, font: {size: 11}}},
                            tooltip: {callbacks: {label: (item) => ` ${item.label}: ${nf(item.parsed)} (${total ? Math.round((item.parsed / total) * 100) : 0}%)`}},
                        },
                    },
                });
            };

            const renderVBar = (el, chart) => {
                const isHour = chart.labels.length > 20;
                const multi = chart.datasets.length > 1;
                const datasets = chart.datasets.map((ds, i) => ({
                    label: ds.label,
                    data: ds.values,
                    backgroundColor: multi ? (ds.sar ? '#E08520' : '#2C634D') : barColors(ds.values),
                    borderRadius: isHour ? 3 : 5,
                    maxBarThickness: isHour ? 22 : 34,
                }));
                return new Chart(el, {
                    type: 'bar',
                    data: {labels: chart.labels, datasets},
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {display: multi},
                            tooltip: {
                                callbacks: {
                                    label: (item) => {
                                        const ds = item.dataset;
                                        const val = item.parsed.y ?? item.parsed.x;
                                        return ' ' + ds.label + ': ' + (ds.sar ? fmtSAR(val) : nf(val));
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {grid: {display: false}, ticks: {maxRotation: 0, autoSkip: true, maxTicksLimit: 12, font: {size: 10}}},
                            y: {beginAtZero: true, ticks: {precision: 0}, grid: {color: gridColor}},
                        },
                    },
                });
            };

            const renderHBar = (el, chart) => {
                const ds = chart.datasets[0];
                return new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: chart.labels,
                        datasets: [{
                            label: ds.label,
                            data: ds.values,
                            backgroundColor: barColors(ds.values),
                            borderRadius: 5,
                            maxBarThickness: 22,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {display: false},
                            tooltip: {
                                callbacks: {
                                    label: (item) => {
                                        const val = item.parsed.x ?? item.parsed.y;
                                        return ' ' + ds.label + ': ' + (ds.sar ? fmtSAR(val) : nf(val));
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {beginAtZero: true, grid: {color: gridColor}, ticks: {callback: (v) => nf(v)}},
                            y: {grid: {display: false}, ticks: {font: {size: 11}}},
                        },
                    },
                });
            };

            const renderLine = (el, chart) => {
                const ctx2d = el.getContext('2d');
                const grad = ctx2d.createLinearGradient(0, 0, 0, 320);
                grad.addColorStop(0, 'rgba(224,133,32,0.28)');
                grad.addColorStop(1, 'rgba(224,133,32,0.02)');
                const datasets = chart.datasets.map((ds) => ds.sar ? {
                    label: ds.label,
                    data: ds.values,
                    type: 'line',
                    borderColor: '#E08520',
                    backgroundColor: grad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHitRadius: 10,
                    yAxisID: 'yRight',
                    order: 1,
                } : {
                    label: ds.label,
                    data: ds.values,
                    type: 'line',
                    borderColor: '#2C634D',
                    backgroundColor: 'rgba(44,99,77,0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHitRadius: 10,
                    yAxisID: 'yLeft',
                    order: 2,
                });
                return new Chart(el, {
                    type: 'line',
                    data: {labels: chart.labels, datasets},
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {mode: 'index', intersect: false},
                        plugins: {
                            legend: {display: false},
                            tooltip: {
                                callbacks: {
                                    label: (item) => {
                                        const ds = datasets[item.datasetIndex];
                                        return ' ' + ds.label + ': ' + (ds.sar ? fmtSAR(item.parsed.y) : nf(item.parsed.y));
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {grid: {display: false}, ticks: {maxRotation: 0, autoSkip: true, maxTicksLimit: 12, font: {size: 11}}},
                            yLeft: {beginAtZero: true, ticks: {precision: 0}, grid: {color: gridColor}},
                            yRight: {beginAtZero: true, position: 'right', grid: {drawOnChartArea: false}, ticks: {callback: (v) => nf(v)}},
                        },
                    },
                });
            };

            const instances = {};
            const renderInto = (el, chart) => {
                switch (chart.kind) {
                    case 'line': return renderLine(el, chart);
                    case 'doughnut': return renderDoughnut(el, chart);
                    case 'vbar': return renderVBar(el, chart);
                    case 'hbar': return renderHBar(el, chart);
                }
                return null;
            };

            document.querySelectorAll('canvas[data-chart]').forEach((el) => {
                const chart = data[el.dataset.chart];
                if (!chart || !chart.has_data || !chart.labels.length) return;
                instances[el.dataset.chart] = renderInto(el, chart);
            });

            // ---- SPA: refresh only the affected chart card ----
            const chartEndpoint = '{{ $chartEndpoint }}';

            const emptyState = () => {
                const div = document.createElement('div');
                div.className = 'flex h-full items-center justify-center text-sm text-gray-400';
                div.textContent = 'No data in scope.';
                return div;
            };

            const loadChart = async (card) => {
                const id = card.dataset.chartCard;
                const form = card.querySelector('form[data-chart-form]');
                const typeSel = card.querySelector('[data-chart-type]');
                const holder = card.querySelector('[data-chart-holder]');

                const params = new URLSearchParams();
                params.set('id', id);
                if (form) {
                    new FormData(form).forEach((v, k) => { if (v) params.set(k, v); });
                }
                if (typeSel) {
                    params.set(id + '_type', typeSel.value);
                }

                try {
                    const res = await fetch(chartEndpoint + '?' + params.toString(), {
                        headers: {'X-Requested-With': 'XMLHttpRequest'},
                    });
                    if (!res.ok) return;
                    const json = await res.json();
                    const chart = json.chart;

                    if (instances[id]) {
                        instances[id].destroy();
                        instances[id] = null;
                    }

                    holder.innerHTML = '';
                    if (chart && chart.has_data && chart.labels.length) {
                        const canvas = document.createElement('canvas');
                        canvas.setAttribute('data-chart', id);
                        holder.appendChild(canvas);
                        instances[id] = renderInto(canvas, chart);
                    } else {
                        holder.appendChild(emptyState());
                    }
                } catch (e) {
                    // noop
                }
            };

            document.querySelectorAll('[data-chart-card]').forEach((card) => {
                const form = card.querySelector('form[data-chart-form]');
                const typeSel = card.querySelector('[data-chart-type]');
                const fire = () => loadChart(card);
                if (form) {
                    form.addEventListener('change', (e) => {
                        if (e.target && e.target.tagName === 'SELECT') {
                            fire();
                        }
                    });
                }
                if (typeSel) {
                    typeSel.addEventListener('change', fire);
                }
            });
        });
    </script>
@endpush
