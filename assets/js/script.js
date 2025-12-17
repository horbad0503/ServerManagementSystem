// Virtualization Management System - Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('Virtualization Management System initialized');
    
    // Overview page functionality
    if (document.getElementById('serverInsightsChart')) {
        console.log('Initializing Overview page');
        initializeOverviewPage();
    }

    // Server management page functionality
    if (document.getElementById('serverUtilizationChart')) {
        console.log('Initializing Server Management page');
        initializeServerManagementPage();
    }
});

function initializeOverviewPage() {
    initializeServerInsightsChart();
    initializeWorkloadInsightsChart();
    initializeCriticalityChart();
    initializeAggregateResourceChart();
    
    // Event listeners for exports
    const exportServerCSV = document.getElementById('exportServerCSV');
    const exportServerPDF = document.getElementById('exportServerPDF');
    const exportWorkloadCSV = document.getElementById('exportWorkloadCSV');
    const exportWorkloadPDF = document.getElementById('exportWorkloadPDF');
    
    if (exportServerCSV) {
        exportServerCSV.addEventListener('click', exportServerCSVHandler);
    }
    if (exportServerPDF) {
        exportServerPDF.addEventListener('click', exportServerPDFHandler);
    }
    if (exportWorkloadCSV) {
        exportWorkloadCSV.addEventListener('click', exportWorkloadCSVHandler);
    }
    if (exportWorkloadPDF) {
        exportWorkloadPDF.addEventListener('click', exportWorkloadPDFHandler);
    }
    
    // Server slider functionality
    const serverSlider = document.getElementById('serverSlider');
    const serverCount = document.getElementById('serverCount');
    const serverSort = document.getElementById('serverSort');
    const serverView = document.getElementById('serverView');
    
    if (serverSlider && serverCount) {
        serverSlider.addEventListener('input', function() {
            serverCount.textContent = this.value;
            updateServerInsightsChart();
        });
    }
    
    if (serverSort) {
        serverSort.addEventListener('change', updateServerInsightsChart);
    }
    
    if (serverView) {
        serverView.addEventListener('change', updateServerInsightsChart);
    }
    
    // Workload slider and filter functionality
    const workloadSlider = document.getElementById('workloadSlider');
    const workloadCount = document.getElementById('workloadCount');
    const workloadSort = document.getElementById('workloadSort');
    const workloadView = document.getElementById('workloadView');
    const workloadStatus = document.getElementById('workloadStatus');
    const exportAggregateCSV = document.getElementById('exportAggregateCSV');
    const exportAggregatePDF = document.getElementById('exportAggregatePDF'); 
    
    if (workloadSlider && workloadCount) {
        workloadSlider.addEventListener('input', function() {
            workloadCount.textContent = this.value;
            updateWorkloadInsightsChart();
        });
    }
    
    if (workloadSort) {
        workloadSort.addEventListener('change', updateWorkloadInsightsChart);
    }
    
    if (workloadView) {
        workloadView.addEventListener('change', updateWorkloadInsightsChart);
    }
    
    if (workloadStatus) {
        workloadStatus.addEventListener('change', updateWorkloadInsightsChart);
    }

    if (exportAggregateCSV) {
        exportAggregateCSV.addEventListener('click', exportAggregateCSVHandler);
    }
    if (exportAggregatePDF) {
        exportAggregatePDF.addEventListener('click', exportAggregatePDFHandler);
    }
    
    // Criticality filter functionality
    const criticalityView = document.getElementById('criticalityView');
    const criticalityChartType = document.getElementById('criticalityChartType');
    const criticalityStatus = document.getElementById('criticalityStatus');
    
    if (criticalityView) {
        criticalityView.addEventListener('change', updateCriticalityChart);
    }
    if (criticalityChartType) {
        criticalityChartType.addEventListener('change', updateCriticalityChart);
    }
    if (criticalityStatus) {
        criticalityStatus.addEventListener('change', updateCriticalityChart);
    }
    
    // Export handlers
    const exportCriticalityCSV = document.getElementById('exportCriticalityCSV');
    const exportCriticalityPDF = document.getElementById('exportCriticalityPDF');
    
    if (exportCriticalityCSV) {
        exportCriticalityCSV.addEventListener('click', exportCriticalityCSVHandler);
    }
    if (exportCriticalityPDF) {
        exportCriticalityPDF.addEventListener('click', exportCriticalityPDFHandler);
    }
}

// Add export handler for criticality data
function exportCriticalityCSVHandler() {
    alert('Exporting criticality data as CSV - Feature coming soon!');
}

function exportCriticalityPDFHandler() {
    alert('Exporting criticality data as PDF - Feature coming soon!');
}

// Add export handlers for workload
function exportWorkloadCSVHandler() {
    // Implement CSV export functionality
    alert('Exporting workload insights as CSV - Feature coming soon!');
}

function exportWorkloadPDFHandler() {
    // Implement PDF export functionality
    alert('Exporting workload insights as PDF - Feature coming soon!');
}

// Rename export functions to avoid conflicts
function exportServerCSVHandler() {
    // Implement CSV export functionality
    alert('Exporting server insights as CSV - Feature coming soon!');
}

function exportServerPDFHandler() {
    // Implement PDF export functionality
    alert('Exporting server insights as PDF - Feature coming soon!');
}

const chartConfig = {
    // Color palette for modern charts
    colors: {
        primary: 'rgba(52, 152, 219, 0.8)',
        secondary: 'rgba(155, 89, 182, 0.8)',
        success: 'rgba(39, 174, 96, 0.8)',
        warning: 'rgba(243, 156, 18, 0.8)',
        danger: 'rgba(231, 76, 60, 0.8)',
        info: 'rgba(23, 162, 184, 0.8)',
        light: 'rgba(236, 240, 241, 0.8)',
        dark: 'rgba(52, 73, 94, 0.8)'
    },
    
    // Common options for all charts
    commonOptions: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 12,
                        weight: '600'
                    },
                    padding: 20,
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(44, 62, 80, 0.9)',
                titleFont: {
                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                    size: 12,
                    weight: '600'
                },
                bodyFont: {
                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                    size: 11
                },
                padding: 12,
                cornerRadius: 8,
                displayColors: true,
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1
            }
        },
        animation: {
            duration: 1000,
            easing: 'easeOutQuart'
        },
        elements: {
            line: {
                tension: 0.4
            }
        }
    }
};

function initializeAggregateResourceChart() {
    const container = document.getElementById('aggregateResourceChart');
    if (!container) return;
    
    // Fetch aggregate data from API
    fetch('api/servers.php?action=aggregate_data')
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(aggData => {
            createAggregateChart(container, aggData);
        })
        .catch(error => {
            console.error('Error loading aggregate data:', error);
            showAggregateChartError(container, 'Error loading aggregate data: ' + error.message);
        });
}

function createAggregateChart(container, aggData) {
    const cpuFree = aggData.free_cpu || (aggData.total_cpu - aggData.used_cpu);
    const ramFree = aggData.free_ram || (aggData.total_ram - aggData.used_ram);
    const storageFree = aggData.free_storage || (aggData.total_storage - aggData.used_storage);
    
    window.aggregateResourceChart = new Chart(container.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: [
                'CPU Used', 'CPU Free',
                'RAM Used', 'RAM Free', 
                'Storage Used', 'Storage Free'
            ],
            datasets: [{
                data: [
                    aggData.used_cpu, cpuFree,
                    aggData.used_ram, ramFree,
                    aggData.used_storage, storageFree
                ],
                backgroundColor: [
                    chartConfig.colors.danger,
                    chartConfig.colors.danger.replace('0.8', '0.4'),
                    chartConfig.colors.primary,
                    chartConfig.colors.primary.replace('0.8', '0.4'),
                    chartConfig.colors.success,
                    chartConfig.colors.success.replace('0.8', '0.4')
                ],
                borderColor: [
                    chartConfig.colors.danger.replace('0.8', '1'),
                    chartConfig.colors.danger.replace('0.8', '1'),
                    chartConfig.colors.primary.replace('0.8', '1'),
                    chartConfig.colors.primary.replace('0.8', '1'),
                    chartConfig.colors.success.replace('0.8', '1'),
                    chartConfig.colors.success.replace('0.8', '1')
                ],
                borderWidth: 2,
                borderRadius: 4,
                spacing: 2
            }]
        },
        options: {
            ...chartConfig.commonOptions,
            cutout: '60%',
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Aggregate Resource Distribution',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            
                            let unit = '';
                            if (label.includes('CPU')) {
                                unit = ' cores';
                            } else if (label.includes('RAM') || label.includes('Storage')) {
                                unit = ' GB';
                            }
                            
                            return `${label}: ${value.toFixed(1)}${unit} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function showAggregateChartError(container, message) {
    const ctx = container.getContext('2d');
    ctx.font = '16px Arial';
    ctx.fillStyle = '#666';
    ctx.textAlign = 'center';
    ctx.fillText(message, container.width / 2, container.height / 2);
}

function initializeServerInsightsChart() {
    const ctx = document.getElementById('serverInsightsChart').getContext('2d');
    
    window.serverInsightsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'CPU Utilization (%)',
                data: [],
                backgroundColor: chartConfig.colors.danger,
                borderColor: chartConfig.colors.danger.replace('0.8', '1'),
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            ...chartConfig.commonOptions,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        },
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    title: {
                        display: true,
                        text: 'Utilization (%)',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                y: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Servers',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            },
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Server CPU Utilization Insights',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                }
            },
            barPercentage: 0.6,
            categoryPercentage: 0.8
        }
    });

    updateServerInsightsChart();
}

function updateServerInsightsChart() {
    const serverSlider = document.getElementById('serverSlider');
    const serverSort = document.getElementById('serverSort');
    const serverView = document.getElementById('serverView');
    
    if (!serverSlider || !serverSort || !serverView) return;
    
    const count = serverSlider.value;
    const sort = serverSort.value;
    const view = serverView.value;
    
    console.log('Fetching server insights:', { count, sort, view });
    
    // Show loading state
    if (window.serverInsightsChart) {
        window.serverInsightsChart.data.labels = ['Loading...'];
        window.serverInsightsChart.data.datasets[0].data = [50];
        window.serverInsightsChart.update();
    }
    
    fetch(`api/servers.php?action=insights&count=${count}&sort=${sort}&view=${view}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            console.log('Received server data:', data);
            
            if (window.serverInsightsChart && data.labels && data.labels.length > 0) {
                window.serverInsightsChart.data.labels = data.labels;
                
                // Update dataset based on selected sort
                let datasetData = [];
                let datasetLabel = '';
                let backgroundColor = '';
                
                switch(sort) {
                    case 'cpu':
                        datasetData = data.cpuData;
                        datasetLabel = 'CPU Utilization (%)';
                        backgroundColor = 'rgba(255, 99, 132, 0.8)';
                        break;
                    case 'ram':
                        datasetData = data.ramData;
                        datasetLabel = 'RAM Utilization (%)';
                        backgroundColor = 'rgba(54, 162, 235, 0.8)';
                        break;
                    case 'storage':
                        datasetData = data.storageData;
                        datasetLabel = 'Storage Utilization (%)';
                        backgroundColor = 'rgba(75, 192, 192, 0.8)';
                        break;
                }
                
                // Update the dataset
                window.serverInsightsChart.data.datasets[0].data = datasetData;
                window.serverInsightsChart.data.datasets[0].label = datasetLabel;
                window.serverInsightsChart.data.datasets[0].backgroundColor = backgroundColor;
                window.serverInsightsChart.data.datasets[0].borderColor = backgroundColor.replace('0.8', '1');
                
                // Update chart title based on current view and sort
                const viewText = serverView.value === 'busiest' ? 'Busiest' : 'Freest';
                let sortText = '';
                switch(serverSort.value) {
                    case 'cpu': sortText = 'CPU Utilization'; break;
                    case 'ram': sortText = 'RAM Utilization'; break;
                    case 'storage': sortText = 'Storage Utilization'; break;
                }
                window.serverInsightsChart.options.plugins.title.text = `${viewText} Servers by ${sortText}`;
                
                window.serverInsightsChart.update();
                
                // Update server details table if server data is available
                if (data.servers) {
                    updateServerDetailsTable(data);
                }
                
                console.log('Server chart updated successfully with', data.labels.length, 'servers');
            } else {
                console.error('Invalid server data received:', data);
                showServerChartError('No server data available');
            }
        })
        .catch(error => {
            console.error('Error updating server insights chart:', error);
            showServerChartError('Error loading data: ' + error.message);
        });
}

function updateServerDetailsTable(serversData) {
    const tableBody = document.querySelector('#serverTable tbody');
    const detailsSection = document.getElementById('serverDetails');
    
    if (!tableBody || !detailsSection) return;
    
    tableBody.innerHTML = '';
    
    if (serversData && serversData.servers && serversData.servers.length > 0) {
        serversData.servers.forEach(server => {
            const row = document.createElement('tr');
            
            // Determine utilization badge colors
            const cpuClass = server.cpu_utilization > 85 ? 'danger' : (server.cpu_utilization > 70 ? 'warning' : 'success');
            const ramClass = server.ram_utilization > 85 ? 'danger' : (server.ram_utilization > 70 ? 'warning' : 'success');
            const storageClass = server.storage_utilization > 85 ? 'danger' : (server.storage_utilization > 70 ? 'warning' : 'success');
            const statusClass = server.status === 'online' ? 'success' : (server.status === 'offline' ? 'danger' : 'warning');
            
            row.innerHTML = `
                <td><strong>${server.server_id}</strong></td>
                <td><span class="badge bg-${cpuClass}">${server.cpu_utilization}%</span></td>
                <td><span class="badge bg-${ramClass}">${server.ram_utilization}%</span></td>
                <td><span class="badge bg-${storageClass}">${server.storage_utilization}%</span></td>
                <td><span class="badge bg-${statusClass}">${server.status}</span></td>
            `;
            
            tableBody.appendChild(row);
        });
        
        detailsSection.style.display = 'block';
    } else {
        detailsSection.style.display = 'none';
    }
}

function showServerChartError(message) {
    if (window.serverInsightsChart) {
        window.serverInsightsChart.data.labels = [message];
        window.serverInsightsChart.data.datasets[0].data = [0];
        window.serverInsightsChart.update();
    }
}

function initializeWorkloadInsightsChart() {
    const ctx = document.getElementById('workloadInsightsChart').getContext('2d');
    
    window.workloadInsightsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'CPU Demand (cores)',
                    data: [],
                    backgroundColor: chartConfig.colors.danger,
                    borderColor: chartConfig.colors.danger.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                },
                {
                    label: 'RAM Demand (GB)',
                    data: [],
                    backgroundColor: chartConfig.colors.primary,
                    borderColor: chartConfig.colors.primary.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                },
                {
                    label: 'Storage Demand (GB)',
                    data: [],
                    backgroundColor: chartConfig.colors.success,
                    borderColor: chartConfig.colors.success.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                }
            ]
        },
        options: {
            ...chartConfig.commonOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Resource Units',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 10, // Slightly smaller font for better fit
                            weight: '500'
                        },
                        // FIXED: Remove rotation and use ellipsis for long labels
                        maxRotation: 0, // Changed from 45 to 0
                        minRotation: 0, // Changed from 45 to 0
                        callback: function(value, index, values) {
                            const label = this.getLabelForValue(value);
                            // Truncate long labels and add ellipsis for better readability
                            return label.length > 20 ? label.substring(0, 20) + '...' : label;
                        }
                    },
                    title: {
                        display: true,
                        text: 'Applications',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            },
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Workload Resource Demands',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                }
            },
            barPercentage: 0.7,
            categoryPercentage: 0.8
        }
    });

    updateWorkloadInsightsChart();
}

function updateWorkloadInsightsChart() {
    const workloadSlider = document.getElementById('workloadSlider');
    const workloadSort = document.getElementById('workloadSort');
    const workloadView = document.getElementById('workloadView');
    const workloadStatus = document.getElementById('workloadStatus');
    
    if (!workloadSlider || !workloadSort || !workloadView || !workloadStatus) return;
    
    const count = workloadSlider.value;
    const sort = workloadSort.value;
    const view = workloadView.value;
    const status = workloadStatus.value;
    
    console.log('Fetching workload insights:', { count, sort, view, status });
    
    // Show loading state
    if (window.workloadInsightsChart) {
        window.workloadInsightsChart.data.labels = ['Loading...'];
        window.workloadInsightsChart.data.datasets[0].data = [0];
        window.workloadInsightsChart.data.datasets[1].data = [0];
        window.workloadInsightsChart.data.datasets[2].data = [0];
        window.workloadInsightsChart.update();
    }
    
    fetch(`api/applications.php?action=workload_insights&count=${count}&sort=${sort}&view=${view}&status=${status}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            console.log('Received workload data:', data);
            
            if (window.workloadInsightsChart && data.labels && data.labels.length > 0) {
                window.workloadInsightsChart.data.labels = data.labels;
                window.workloadInsightsChart.data.datasets[0].data = data.cpuData;
                window.workloadInsightsChart.data.datasets[1].data = data.ramData;
                window.workloadInsightsChart.data.datasets[2].data = data.storageData;
                
                // Store current data for click events
                window.currentWorkloadData = data;
                
                // Update chart title based on current view and sort
                const viewText = workloadView.value === 'most_intensive' ? 'Most Intensive' : 'Least Intensive';
                let sortText = '';
                switch(workloadSort.value) {
                    case 'cpu': sortText = 'CPU Demand'; break;
                    case 'ram': sortText = 'RAM Demand'; break;
                    case 'storage': sortText = 'Storage Demand'; break;
                    case 'combined': sortText = 'Combined Intensity'; break;
                }
                window.workloadInsightsChart.options.plugins.title.text = `${viewText} Workloads by ${sortText}`;
                
                window.workloadInsightsChart.update();
                
                // Update workload details table
                updateWorkloadDetailsTable(data.applications);
                console.log('Workload chart updated successfully with', data.labels.length, 'workloads');
            } else {
                console.error('Invalid workload data received:', data);
                showWorkloadChartError('No workload data available');
            }
        })
        .catch(error => {
            console.error('Error updating workload insights chart:', error);
            showWorkloadChartError('Error loading data: ' + error.message);
        });
}

function showWorkloadChartError(message) {
    if (window.workloadInsightsChart) {
        window.workloadInsightsChart.data.labels = [message];
        window.workloadInsightsChart.data.datasets[0].data = [0];
        window.workloadInsightsChart.data.datasets[1].data = [0];
        window.workloadInsightsChart.data.datasets[2].data = [0];
        window.workloadInsightsChart.update();
    }
}

function updateWorkloadDetailsTable(applications) {
    const tableBody = document.querySelector('#workloadTable tbody');
    const detailsSection = document.getElementById('workloadDetails');
    
    if (!tableBody || !detailsSection) return;
    
    tableBody.innerHTML = '';
    
    if (applications && applications.length > 0) {
        applications.forEach(app => {
            const combinedIntensity = (app.cpu_demand * 0.4 + app.ram_demand * 0.3 + app.storage_demand * 0.3).toFixed(2);
            const row = document.createElement('tr');
            
            row.innerHTML = `
                <td><strong>${app.app_id}</strong></td>
                <td>${app.name || 'N/A'}</td>
                <td><span class="badge bg-info">${app.type.replace('_', ' ').toUpperCase()}</span></td>
                <td><span class="badge bg-${getCriticalityBadgeColor(app.criticality)}">${app.criticality}</span></td>
                <td>${app.cpu_demand} cores</td>
                <td>${app.ram_demand} GB</td>
                <td>${app.storage_demand} GB</td>
                <td>${combinedIntensity}</td>
                <td><span class="badge bg-${app.status === 'running' ? 'success' : 'danger'}">${app.status}</span></td>
            `;
            
            tableBody.appendChild(row);
        });
        
        detailsSection.style.display = 'block';
    } else {
        detailsSection.style.display = 'none';
    }
}

function showWorkloadDetails(application) {
    // You can enhance this to show a modal with detailed application information
    console.log('Clicked workload:', application);
    // For now, just log to console. You can implement a modal similar to server inspection
}


function initializeCriticalityChart() {
    const ctx = document.getElementById('criticalityChart').getContext('2d');
    
    window.criticalityChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Critical', 'Business', 'Non-Critical'],
            datasets: [{
                label: 'Number of Applications',
                data: [],
                backgroundColor: [
                    chartConfig.colors.danger,
                    chartConfig.colors.warning,
                    chartConfig.colors.success
                ],
                borderColor: [
                    chartConfig.colors.danger.replace('0.8', '1'),
                    chartConfig.colors.warning.replace('0.8', '1'),
                    chartConfig.colors.success.replace('0.8', '1')
                ],
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            ...chartConfig.commonOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Number of Applications',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    }
                }
            },
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Workloads by Criticality',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                }
            }
        }
    });

    updateCriticalityChart();
}

function updateCriticalityChart() {
    const criticalityView = document.getElementById('criticalityView');
    const criticalityChartType = document.getElementById('criticalityChartType');
    const criticalityStatus = document.getElementById('criticalityStatus');
    
    if (!criticalityView || !criticalityChartType || !criticalityStatus) return;
    
    const view = criticalityView.value;
    const chartType = criticalityChartType.value;
    const status = criticalityStatus.value;
    
    console.log('Fetching criticality data:', { view, chartType, status });
    
    // Show loading state
    if (window.criticalityChart) {
        window.criticalityChart.data.labels = ['Loading...'];
        window.criticalityChart.data.datasets[0].data = [0];
        window.criticalityChart.update();
    }
    
    fetch(`api/applications.php?action=criticality_data&status=${status}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            console.log('Received criticality data:', data);
            
            if (window.criticalityChart && data.labels && data.labels.length > 0) {
                updateCriticalityChartData(data, view, chartType);
                updateCriticalityDetailsTable(data);
                console.log('Criticality chart updated successfully');
            } else {
                console.error('Invalid criticality data received:', data);
                showCriticalityChartError('No criticality data available');
            }
        })
        .catch(error => {
            console.error('Error updating criticality chart:', error);
            showCriticalityChartError('Error loading data: ' + error.message);
        });
}

function updateCriticalityChartData(data, view, chartType) {
    // Update chart type
    window.criticalityChart.config.type = chartType;
    
    // Update labels and data based on selected view
    window.criticalityChart.data.labels = data.labels;
    
    let datasetData = [];
    let datasetLabel = '';
    let backgroundColor = [
        'rgba(255, 99, 132, 0.8)',  // Critical - Red
        'rgba(255, 205, 86, 0.8)',  // Business - Yellow
        'rgba(75, 192, 192, 0.8)'   // Non-critical - Teal
    ];
    
    switch(view) {
        case 'count':
            datasetData = data.counts;
            datasetLabel = 'Number of Applications';
            break;
        case 'cpu':
            datasetData = data.cpu_demands;
            datasetLabel = 'Total CPU Demand (cores)';
            break;
        case 'ram':
            datasetData = data.ram_demands;
            datasetLabel = 'Total RAM Demand (GB)';
            break;
        case 'storage':
            datasetData = data.storage_demands;
            datasetLabel = 'Total Storage Demand (GB)';
            break;
    }
    
    // Update the dataset
    window.criticalityChart.data.datasets[0].data = datasetData;
    window.criticalityChart.data.datasets[0].label = datasetLabel;
    window.criticalityChart.data.datasets[0].backgroundColor = backgroundColor;
    
    // Update chart title based on current view
    let viewText = '';
    switch(view) {
        case 'count': viewText = 'Number of Applications'; break;
        case 'cpu': viewText = 'CPU Demand'; break;
        case 'ram': viewText = 'RAM Demand'; break;
        case 'storage': viewText = 'Storage Demand'; break;
    }
    
    let chartTypeText = '';
    switch(chartType) {
        case 'bar': chartTypeText = 'Bar Chart'; break;
        case 'pie': chartTypeText = 'Pie Chart'; break;
        case 'doughnut': chartTypeText = 'Doughnut Chart'; break;
    }
    
    window.criticalityChart.options.plugins.title.text = `Workloads by Criticality - ${viewText}`;
    
    // Adjust options for different chart types
    if (chartType === 'pie' || chartType === 'doughnut') {
        window.criticalityChart.options.scales = {};
        window.criticalityChart.options.plugins.tooltip.callbacks.label = function(context) {
            const label = context.label || '';
            const value = context.parsed;
            const total = context.dataset.data.reduce((a, b) => a + b, 0);
            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
            
            let unit = '';
            if (view === 'cpu') {
                unit = ' cores';
            } else if (view === 'ram' || view === 'storage') {
                unit = ' GB';
            }
            
            return `${label}: ${value.toFixed(1)}${unit} (${percentage}%)`;
        };
    } else {
        // Bar chart options
        window.criticalityChart.options.scales = {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: datasetLabel
                }
            }
        };
        window.criticalityChart.options.plugins.tooltip.callbacks.label = function(context) {
            const label = context.dataset.label || '';
            const value = context.parsed.y;
            
            let unit = '';
            if (view === 'cpu') {
                unit = ' cores';
            } else if (view === 'ram' || view === 'storage') {
                unit = ' GB';
            }
            
            return `${label}: ${value.toFixed(1)}${unit}`;
        };
    }
    
    window.criticalityChart.update();
}

function updateCriticalityDetailsTable(data) {
    const tableBody = document.querySelector('#criticalityTable tbody');
    const detailsSection = document.getElementById('criticalityDetails');
    
    if (!tableBody || !detailsSection) return;
    
    tableBody.innerHTML = '';
    
    if (data.details && data.details.length > 0) {
        data.details.forEach((detail, index) => {
            const row = document.createElement('tr');
            
            const avgCpu = detail.count > 0 ? (detail.total_cpu / detail.count).toFixed(1) : '0.0';
            const avgRam = detail.count > 0 ? (detail.total_ram / detail.count).toFixed(1) : '0.0';
            const percentage = data.percentages[index];
            
            row.innerHTML = `
                <td>
                    <span class="badge bg-${getCriticalityBadgeColor(detail.criticality)}">
                        ${ucfirst(detail.criticality)}
                    </span>
                </td>
                <td><strong>${detail.count}</strong></td>
                <td>${percentage}%</td>
                <td>${parseFloat(detail.total_cpu).toFixed(1)} cores</td>
                <td>${parseFloat(detail.total_ram).toFixed(1)} GB</td>
                <td>${parseFloat(detail.total_storage).toFixed(1)} GB</td>
                <td>${avgCpu} cores</td>
                <td>${avgRam} GB</td>
            `;
            
            tableBody.appendChild(row);
        });
        
        detailsSection.style.display = 'block';
    } else {
        detailsSection.style.display = 'none';
    }
}

function showCriticalityChartError(message) {
    if (window.criticalityChart) {
        window.criticalityChart.data.labels = [message];
        window.criticalityChart.data.datasets[0].data = [0];
        window.criticalityChart.update();
    }
}

// Helper function to capitalize first letter
function ucfirst(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

// Enhanced Export Handlers
function exportServerCSVHandler() {
    const serverSlider = document.getElementById('serverSlider');
    const serverSort = document.getElementById('serverSort');
    const serverView = document.getElementById('serverView');
    
    const count = serverSlider ? serverSlider.value : 'all';
    const sort = serverSort ? serverSort.value : 'cpu';
    const view = serverView ? serverView.value : 'busiest';
    
    window.location.href = `api/export.php?type=server_insights&format=csv&count=${count}&sort=${sort}&view=${view}`;
}

function exportServerPDFHandler() {
    const serverSlider = document.getElementById('serverSlider');
    const serverSort = document.getElementById('serverSort');
    const serverView = document.getElementById('serverView');
    
    const count = serverSlider ? serverSlider.value : 'all';
    const sort = serverSort ? serverSort.value : 'cpu';
    const view = serverView ? serverView.value : 'busiest';
    
    window.location.href = `api/export.php?type=server_insights&format=pdf&count=${count}&sort=${sort}&view=${view}`;
}

function exportWorkloadCSVHandler() {
    const workloadSlider = document.getElementById('workloadSlider');
    const workloadSort = document.getElementById('workloadSort');
    const workloadView = document.getElementById('workloadView');
    const workloadStatus = document.getElementById('workloadStatus');
    
    const count = workloadSlider ? workloadSlider.value : 'all';
    const sort = workloadSort ? workloadSort.value : 'cpu';
    const view = workloadView ? workloadView.value : 'most_intensive';
    const status = workloadStatus ? workloadStatus.value : 'all';
    
    window.location.href = `api/export.php?type=workload_insights&format=csv&count=${count}&sort=${sort}&view=${view}&status=${status}`;
}

function exportWorkloadPDFHandler() {
    const workloadSlider = document.getElementById('workloadSlider');
    const workloadSort = document.getElementById('workloadSort');
    const workloadView = document.getElementById('workloadView');
    const workloadStatus = document.getElementById('workloadStatus');
    
    const count = workloadSlider ? workloadSlider.value : 'all';
    const sort = workloadSort ? workloadSort.value : 'cpu';
    const view = workloadView ? workloadView.value : 'most_intensive';
    const status = workloadStatus ? workloadStatus.value : 'all';
    
    window.location.href = `api/export.php?type=workload_insights&format=pdf&count=${count}&sort=${sort}&view=${view}&status=${status}`;
}

function exportCriticalityCSVHandler() {
    const criticalityView = document.getElementById('criticalityView');
    const criticalityStatus = document.getElementById('criticalityStatus');
    
    const view = criticalityView ? criticalityView.value : 'count';
    const status = criticalityStatus ? criticalityStatus.value : 'all';
    
    window.location.href = `api/export.php?type=criticality_data&format=csv&view=${view}&status=${status}`;
}

function exportCriticalityPDFHandler() {
    const criticalityView = document.getElementById('criticalityView');
    const criticalityStatus = document.getElementById('criticalityStatus');
    
    const view = criticalityView ? criticalityView.value : 'count';
    const status = criticalityStatus ? criticalityStatus.value : 'all';
    
    window.location.href = `api/export.php?type=criticality_data&format=pdf&view=${view}&status=${status}`;
}

function exportAggregateCSVHandler() {
    window.location.href = 'api/export.php?type=aggregate_data&format=csv';
}

function exportAggregatePDFHandler() {
    window.location.href = 'api/export.php?type=aggregate_data&format=pdf';
}

// ==================== SERVER MANAGEMENT PAGE FUNCTIONS ====================
function initializeServerManagementPage() {
    initializeServerCharts();
    initializeServerEventListeners();
    initializeUtilizationCalculations();
    initializeUpdateUtilizationCalculations();
    initializeBulkImport();
    initializeFileUploadValidation();

        
    // Add export event listeners for servers page
    const exportServersCSV = document.getElementById('exportServersCSV');
    
    if (exportServersCSV) {
        exportServersCSV.addEventListener('click', exportServersCSVHandler);
    }
}

function initializeServerCharts() {
    const utilCtx = document.getElementById('serverUtilizationChart');
    if (!utilCtx) return;
    
    window.serverUtilizationChart = new Chart(utilCtx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'CPU Utilization (%)',
                    data: [],
                    backgroundColor: chartConfig.colors.danger,
                    borderColor: chartConfig.colors.danger.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                },
                {
                    label: 'RAM Utilization (%)',
                    data: [],
                    backgroundColor: chartConfig.colors.primary,
                    borderColor: chartConfig.colors.primary.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                },
                {
                    label: 'Storage Utilization (%)',
                    data: [],
                    backgroundColor: chartConfig.colors.success,
                    borderColor: chartConfig.colors.success.replace('0.8', '1'),
                    borderWidth: 2,
                    borderRadius: 8,
                }
            ]
        },
        options: {
            ...chartConfig.commonOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        },
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    title: {
                        display: true,
                        text: 'Utilization (%)',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Servers',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            },
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Server Resource Utilization',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                }
            },
            barPercentage: 0.6,
            categoryPercentage: 0.8
        }
    });

    loadUtilizationData();
}

function loadUtilizationData() {
    fetch('api/servers.php?action=utilization_data')
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (window.serverUtilizationChart && data.labels) {
                window.serverUtilizationChart.data.labels = data.labels;
                window.serverUtilizationChart.data.datasets[0].data = data.cpu;
                window.serverUtilizationChart.data.datasets[1].data = data.ram;
                window.serverUtilizationChart.data.datasets[2].data = data.storage;
                window.serverUtilizationChart.update();
            }
        })
        .catch(error => {
            console.error('Error loading utilization data:', error);
        });
}

function initializeServerEventListeners() {
    // Select All checkbox
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.server-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateActionButtons();
        });
    }

    // Individual checkboxes
    document.querySelectorAll('.server-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateActionButtons);
    });

    // Add Server Form
    const addServerForm = document.getElementById('addServerForm');
    if (addServerForm) {
        addServerForm.addEventListener('submit', addServer);
    }

    const updateServerBtn = document.getElementById('updateServerBtn');
    if (updateServerBtn) {
        updateServerBtn.addEventListener('click', showUpdateModal);
    }

    document.querySelectorAll('.edit-server').forEach(button => {
        button.addEventListener('click', function() {
            const serverId = this.getAttribute('data-server-id');
            loadServerForEdit(serverId);
        });
    });

    const updateServerForm = document.getElementById('updateServerForm');
    if (updateServerForm) {
        updateServerForm.addEventListener('submit', updateServer);
    }

    // Delete functionality
    const deleteServerBtn = document.getElementById('deleteServerBtn');
    if (deleteServerBtn) {
        deleteServerBtn.addEventListener('click', showDeleteConfirm);
    }

    const confirmDelete = document.getElementById('confirmDelete');
    if (confirmDelete) {
        confirmDelete.addEventListener('change', function() {
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.disabled = !this.checked;
            }
        });
    }

    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', deleteServers);
    }

    // Inspect Server
    document.querySelectorAll('.inspect-server').forEach(button => {
        button.addEventListener('click', function() {
            const serverId = this.getAttribute('data-server-id');
            inspectServer(serverId);
        });
    });

    // Bulk Import
    const bulkImportBtn = document.getElementById('bulkImportBtn');
    if (bulkImportBtn) {
        bulkImportBtn.addEventListener('click', function() {
            const modalElement = document.getElementById('bulkImportModal');
            if (modalElement) {
                new bootstrap.Modal(modalElement).show();
            }
        });
    }

    // Export buttons
    const exportInspectCSV = document.getElementById('exportInspectCSV');
    const exportInspectPDF = document.getElementById('exportInspectPDF');
    
    if (exportInspectCSV) {
        exportInspectCSV.addEventListener('click', function() {
            exportInspectData('csv');
        });
    }
    if (exportInspectPDF) {
        exportInspectPDF.addEventListener('click', function() {
            exportInspectData('pdf');
        });
    }


}

function updateActionButtons() {
    const checkedBoxes = document.querySelectorAll('.server-checkbox:checked');
    const hasSelection = checkedBoxes.length > 0;
    
    const updateBtn = document.getElementById('updateServerBtn');
    const deleteBtn = document.getElementById('deleteServerBtn');
    
    if (updateBtn) updateBtn.disabled = !hasSelection;
    if (deleteBtn) deleteBtn.disabled = !hasSelection;
}

function addServer(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    // Basic validation
    if (!data.server_id || !data.cpu_total || !data.ram_total || !data.storage_total) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Convert number fields
    data.cpu_total = parseFloat(data.cpu_total);
    data.cpu_used = parseFloat(data.cpu_used) || 0;
    data.ram_total = parseFloat(data.ram_total);
    data.ram_used = parseFloat(data.ram_used) || 0;
    data.storage_total = parseFloat(data.storage_total);
    data.storage_used = parseFloat(data.storage_used) || 0;
    data.network_bandwidth = data.network_bandwidth ? parseFloat(data.network_bandwidth) : null;
    
    fetch('api/servers.php?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            alert('Server added successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('addServerModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error adding server:', error);
        alert('Error adding server: ' + error.message);
    });
}

function showUpdateModal() {
    const checkedBoxes = document.querySelectorAll('.server-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one server to update');
        return;
    }
    
    if (checkedBoxes.length > 1) {
        alert('Please select only one server to update at a time');
        return;
    }
    
    const serverId = checkedBoxes[0].value;
    loadServerForEdit(serverId);
}

function loadServerForEdit(serverId) {
    fetch(`api/servers.php?action=get_server&server_id=${serverId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(result => {
            if(result.success) {
                populateUpdateForm(result.server);
                const modalElement = document.getElementById('updateServerModal');
                if (modalElement) {
                    new bootstrap.Modal(modalElement).show();
                }
                
                // Initialize utilization displays with current values
                updateUpdateUtilizationDisplays();
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error loading server for edit:', error);
            alert('Error loading server: ' + error.message);
        });
}

function populateUpdateForm(server) {
    const form = document.getElementById('updateServerForm');
    if (!form) return;
    
    // Set hidden server ID
    form.querySelector('[name="id"]').value = server.id;
    
    // Populate form fields
    form.querySelector('[name="server_id"]').value = server.server_id;
    form.querySelector('[name="name"]').value = server.name || '';
    form.querySelector('[name="type"]').value = server.type;
    form.querySelector('[name="status"]').value = server.status;
    form.querySelector('[name="cpu_total"]').value = server.cpu_total;
    form.querySelector('[name="cpu_used"]').value = server.cpu_used;
    form.querySelector('[name="ram_total"]').value = server.ram_total;
    form.querySelector('[name="ram_used"]').value = server.ram_used;
    form.querySelector('[name="storage_total"]').value = server.storage_total;
    form.querySelector('[name="storage_used"]').value = server.storage_used;
    form.querySelector('[name="network_bandwidth"]').value = server.network_bandwidth || '';
    
    // Re-initialize event listeners after populating form
    setTimeout(() => {
        initializeUpdateUtilizationCalculations();
    }, 100);
}

function updateServer(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    // Basic validation
    if (!data.server_id || !data.cpu_total || !data.ram_total || !data.storage_total) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Convert number fields
    data.id = parseInt(data.id);
    data.cpu_total = parseFloat(data.cpu_total);
    data.cpu_used = parseFloat(data.cpu_used) || 0;
    data.ram_total = parseFloat(data.ram_total);
    data.ram_used = parseFloat(data.ram_used) || 0;
    data.storage_total = parseFloat(data.storage_total);
    data.storage_used = parseFloat(data.storage_used) || 0;
    data.network_bandwidth = data.network_bandwidth ? parseFloat(data.network_bandwidth) : null;
    
    fetch('api/servers.php?action=update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            alert('Server updated successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('updateServerModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error updating server:', error);
        alert('Error updating server: ' + error.message);
    });
}

function updateUpdateUtilizationDisplays() {
    const form = document.getElementById('updateServerForm');
    if (!form) return;
    
    const formData = new FormData(form);
    
    const cpuTotal = parseFloat(formData.get('cpu_total')) || 0;
    const cpuUsed = parseFloat(formData.get('cpu_used')) || 0;
    const ramTotal = parseFloat(formData.get('ram_total')) || 0;
    const ramUsed = parseFloat(formData.get('ram_used')) || 0;
    const storageTotal = parseFloat(formData.get('storage_total')) || 0;
    const storageUsed = parseFloat(formData.get('storage_used')) || 0;
    
    const cpuUtilDisplay = document.getElementById('updateCpuUtilDisplay');
    const ramUtilDisplay = document.getElementById('updateRamUtilDisplay');
    const storageUtilDisplay = document.getElementById('updateStorageUtilDisplay');
    
    if (cpuUtilDisplay) {
        const cpuUtil = cpuTotal > 0 ? ((cpuUsed / cpuTotal) * 100).toFixed(1) : 0;
        cpuUtilDisplay.textContent = `${cpuUtil}%`;
        cpuUtilDisplay.className = `form-control-plaintext ${getUtilizationColorClass(cpuUtil)}`;
    }
    
    if (ramUtilDisplay) {
        const ramUtil = ramTotal > 0 ? ((ramUsed / ramTotal) * 100).toFixed(1) : 0;
        ramUtilDisplay.textContent = `${ramUtil}%`;
        ramUtilDisplay.className = `form-control-plaintext ${getUtilizationColorClass(ramUtil)}`;
    }
    
    if (storageUtilDisplay) {
        const storageUtil = storageTotal > 0 ? ((storageUsed / storageTotal) * 100).toFixed(1) : 0;
        storageUtilDisplay.textContent = `${storageUtil}%`;
        storageUtilDisplay.className = `form-control-plaintext ${getUtilizationColorClass(storageUtil)}`;
    }
}

// Add utilization calculation for update form
function initializeUpdateUtilizationCalculations() {
    const form = document.getElementById('updateServerForm');
    if (!form) return;
    
    // Calculate utilizations when values change
    const utilizationFields = ['cpu_total', 'cpu_used', 'ram_total', 'ram_used', 'storage_total', 'storage_used'];
    
    utilizationFields.forEach(field => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            // Remove existing event listeners to avoid duplicates
            input.replaceWith(input.cloneNode(true));
            
            // Get the new input reference
            const newInput = form.querySelector(`[name="${field}"]`);
            newInput.addEventListener('input', updateUpdateUtilizationDisplays);
            newInput.addEventListener('change', updateUpdateUtilizationDisplays);
        }
    });
    
    // Initial calculation
    updateUpdateUtilizationDisplays();
}

// Helper function to get color class based on utilization percentage
function getUtilizationColorClass(utilization) {
    const util = parseFloat(utilization);
    if (util > 85) return 'text-danger fw-bold';
    if (util > 70) return 'text-warning fw-bold';
    return 'text-success fw-bold';
}

function showDeleteConfirm() {
    const checkedBoxes = document.querySelectorAll('.server-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one server to delete');
        return;
    }
    
    const confirmDelete = document.getElementById('confirmDelete');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    if (confirmDelete) confirmDelete.checked = false;
    if (confirmDeleteBtn) confirmDeleteBtn.disabled = true;
    
    const modalElement = document.getElementById('deleteConfirmModal');
    if (modalElement) {
        new bootstrap.Modal(modalElement).show();
    }
}

function deleteServers() {
    const checkedBoxes = document.querySelectorAll('.server-checkbox:checked');
    const serverIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (serverIds.length === 0) {
        alert('No servers selected for deletion');
        return;
    }
    
    fetch('api/servers.php?action=delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ ids: serverIds })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            alert('Servers deleted successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error deleting servers:', error);
        alert('Error deleting servers: ' + error.message);
    });
}

function inspectServer(serverId) {
    fetch(`api/servers.php?action=inspect&server_id=${serverId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(result => {
            if(result.success) {
                displayInspectContent(result.server, result.applications);
                const inspectSection = document.getElementById('inspectSection');
                if (inspectSection) {
                    inspectSection.style.display = 'block';
                    inspectSection.scrollIntoView({ behavior: 'smooth' });
                }
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error inspecting server:', error);
            alert('Error inspecting server: ' + error.message);
        });
}

function displayInspectContent(server, applications) {
    const cpuUtil = server.cpu_total > 0 ? ((server.cpu_used / server.cpu_total) * 100).toFixed(1) : 0;
    const ramUtil = server.ram_total > 0 ? ((server.ram_used / server.ram_total) * 100).toFixed(1) : 0;
    const storageUtil = server.storage_total > 0 ? ((server.storage_used / server.storage_total) * 100).toFixed(1) : 0;
    
    let html = `
        <div class="row">
            <div class="col-md-6">
                <h6>Server Details</h6>
                <table class="table table-sm">
                    <tr><th>Server ID:</th><td>${server.server_id}</td></tr>
                    <tr><th>Name:</th><td>${server.name || 'N/A'}</td></tr>
                    <tr><th>Type:</th><td>${server.type}</td></tr>
                    <tr><th>Status:</th><td>${server.status}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Resource Utilization</h6>
                <table class="table table-sm">
                    <tr>
                        <th>CPU:</th>
                        <td>${server.cpu_used}/${server.cpu_total} cores (${cpuUtil}%)</td>
                    </tr>
                    <tr>
                        <th>RAM:</th>
                        <td>${server.ram_used}/${server.ram_total} GB (${ramUtil}%)</td>
                    </tr>
                    <tr>
                        <th>Storage:</th>
                        <td>${server.storage_used}/${server.storage_total} GB (${storageUtil}%)</td>
                    </tr>
                    <tr><th>Network:</th><td>${server.network_bandwidth || 'N/A'} Gbps</td></tr>
                </table>
            </div>
        </div>
    `;
    
    if(applications && applications.length > 0) {
        html += `
            <div class="row mt-4">
                <div class="col-12">
                    <h6>Applications on this Server</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>App ID</th>
                                    <th>Type</th>
                                    <th>Criticality</th>
                                    <th>CPU Demand</th>
                                    <th>RAM Demand</th>
                                    <th>Storage Demand</th>
                                </tr>
                            </thead>
                            <tbody>
        `;
        
        applications.forEach(app => {
            html += `
                <tr>
                    <td>${app.app_id}</td>
                    <td>${app.type}</td>
                    <td><span class="badge bg-${getCriticalityBadgeColor(app.criticality)}">${app.criticality}</span></td>
                    <td>${app.cpu_demand} cores</td>
                    <td>${app.ram_demand} GB</td>
                    <td>${app.storage_demand} GB</td>
                </tr>
            `;
        });
        
        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
    } else {
        html += `
            <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-info">No applications running on this server.</div>
                </div>
            </div>
        `;
    }
    
    const inspectContent = document.getElementById('inspectContent');
    if (inspectContent) {
        inspectContent.innerHTML = html;
    }
}

function getCriticalityBadgeColor(criticality) {
    switch(criticality) {
        case 'critical': return 'danger';
        case 'business': return 'warning';
        case 'non-critical': return 'success';
        default: return 'secondary';
    }
}

function initializeUtilizationCalculations() {
    const form = document.getElementById('addServerForm');
    if (!form) return;
    
    // Calculate utilizations when values change
    ['cpu_total', 'cpu_used', 'ram_total', 'ram_used', 'storage_total', 'storage_used'].forEach(field => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.addEventListener('input', updateUtilizationDisplays);
        }
    });
    
    // Initial calculation
    updateUtilizationDisplays();
}

function updateUtilizationDisplays() {
    const form = document.getElementById('addServerForm');
    if (!form) return;
    
    const formData = new FormData(form);
    
    const cpuTotal = parseFloat(formData.get('cpu_total')) || 0;
    const cpuUsed = parseFloat(formData.get('cpu_used')) || 0;
    const ramTotal = parseFloat(formData.get('ram_total')) || 0;
    const ramUsed = parseFloat(formData.get('ram_used')) || 0;
    const storageTotal = parseFloat(formData.get('storage_total')) || 0;
    const storageUsed = parseFloat(formData.get('storage_used')) || 0;
    
    const cpuUtilDisplay = document.getElementById('cpuUtilDisplay');
    const ramUtilDisplay = document.getElementById('ramUtilDisplay');
    const storageUtilDisplay = document.getElementById('storageUtilDisplay');
    
    if (cpuUtilDisplay) {
        cpuUtilDisplay.textContent = cpuTotal > 0 ? ((cpuUsed / cpuTotal) * 100).toFixed(1) + '%' : '0%';
    }
    
    if (ramUtilDisplay) {
        ramUtilDisplay.textContent = ramTotal > 0 ? ((ramUsed / ramTotal) * 100).toFixed(1) + '%' : '0%';
    }
    
    if (storageUtilDisplay) {
        storageUtilDisplay.textContent = storageTotal > 0 ? ((storageUsed / storageTotal) * 100).toFixed(1) + '%' : '0%';
    }
}

function exportInspectData(format) {
    const inspectContent = document.getElementById('inspectContent');
    if (inspectContent && inspectContent.innerHTML.includes('Server Details')) {
        // Extract server ID from inspect content
        const serverIdMatch = inspectContent.innerHTML.match(/Server ID:.*?<td>([^<]+)</);
        if (serverIdMatch && serverIdMatch[1]) {
            window.location.href = `api/export.php?type=server_inspect&format=${format}&server_id=${serverIdMatch[1].trim()}`;
        } else {
            alert('Unable to export inspect data: Server ID not found');
        }
    } else {
        alert('No server inspection data available to export');
    }
}

// Utility function for error handling
function handleApiError(error, context) {
    console.error(`Error in ${context}:`, error);
    alert(`Error ${context}: ${error.message}`);
}

// Application Management JavaScript
function initializeApplicationManagement() {
    initializeAppEventListeners();
    initializeAppFilters();
    initializeBulkImport();
    initializeFileUploadValidation();

    // Add export event listeners for applications page
    const exportAppsCSV = document.getElementById('exportAppsCSV');
    
    if (exportAppsCSV) {
        exportAppsCSV.addEventListener('click', exportAppsCSVHandler);
    }
}

// Add these new export handler functions
function exportServersCSVHandler() {
    window.location.href = 'api/export.php?type=servers&format=csv';
}


function exportAppsCSVHandler() {
    window.location.href = 'api/export.php?type=applications&format=csv';
}

function initializeAppEventListeners() {
    // Select All checkbox
    const selectAllApps = document.getElementById('selectAllApps');
    if (selectAllApps) {
        selectAllApps.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.app-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateAppActionButtons();
        });
    }

    // Individual checkboxes
    document.querySelectorAll('.app-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateAppActionButtons);
    });

    // Add Application Form
    const addAppForm = document.getElementById('addAppForm');
    if (addAppForm) {
        addAppForm.addEventListener('submit', addApplication);
    }

    // Update Application functionality
    const updateAppBtn = document.getElementById('updateAppBtn');
    if (updateAppBtn) {
        updateAppBtn.addEventListener('click', showUpdateAppModal);
    }

    // Edit Application buttons in table
    document.querySelectorAll('.edit-app').forEach(button => {
        button.addEventListener('click', function() {
            const appId = this.getAttribute('data-app-id');
            loadAppForEdit(appId);
        });
    });

    // Update Application Form
    const updateAppForm = document.getElementById('updateAppForm');
    if (updateAppForm) {
        updateAppForm.addEventListener('submit', updateApplication);
    }

    // Delete functionality
    const deleteAppBtn = document.getElementById('deleteAppBtn');
    if (deleteAppBtn) {
        deleteAppBtn.addEventListener('click', showAppDeleteConfirm);
    }

    const confirmAppDelete = document.getElementById('confirmAppDelete');
    if (confirmAppDelete) {
        confirmAppDelete.addEventListener('change', function() {
            const confirmAppDeleteBtn = document.getElementById('confirmAppDeleteBtn');
            if (confirmAppDeleteBtn) {
                confirmAppDeleteBtn.disabled = !this.checked;
            }
        });
    }

    const confirmAppDeleteBtn = document.getElementById('confirmAppDeleteBtn');
    if (confirmAppDeleteBtn) {
        confirmAppDeleteBtn.addEventListener('click', deleteApplications);
    }

    // Inspect Application
    document.querySelectorAll('.inspect-app').forEach(button => {
        button.addEventListener('click', function() {
            const appId = this.getAttribute('data-app-id');
            inspectApplication(appId);
        });
    });

    // Bulk Import
    const bulkImportAppBtn = document.getElementById('bulkImportAppBtn');
    if (bulkImportAppBtn) {
        bulkImportAppBtn.addEventListener('click', function() {
            const modalElement = document.getElementById('bulkImportAppModal');
            if (modalElement) {
                new bootstrap.Modal(modalElement).show();
            }
        });
    }

    // Export buttons
    const exportInspectAppCSV = document.getElementById('exportInspectAppCSV');
    const exportInspectAppPDF = document.getElementById('exportInspectAppPDF');
    
    if (exportInspectAppCSV) {
        exportInspectAppCSV.addEventListener('click', function() {
            exportInspectAppData('csv');
        });
    }
    if (exportInspectAppPDF) {
        exportInspectAppPDF.addEventListener('click', function() {
            exportInspectAppData('pdf');
        });
    }
}

function initializeAppFilters() {
    // Filter functionality
    const filterCriticality = document.getElementById('filterCriticality');
    const filterType = document.getElementById('filterType');
    const filterAssignment = document.getElementById('filterAssignment');
    const searchApp = document.getElementById('searchApp');

    // Log initial table data for debugging
    console.log('Initializing application filters...');
    const rows = document.querySelectorAll('#appsTable tbody tr');
    rows.forEach((row, index) => {
        const criticality = row.cells[4].textContent.trim().toLowerCase();
        const type = row.cells[3].textContent.trim().toLowerCase().replace(' ', '_');
        const assignment = row.cells[8].textContent.trim().toLowerCase();
        console.log(`Row ${index}:`, { criticality, type, assignment });
    });

    [filterCriticality, filterType, filterAssignment, searchApp].forEach(element => {
        if (element) {
            element.addEventListener('change', filterApplications);
            element.addEventListener('input', filterApplications);
        }
    });

    // Initial filter to show all
    filterApplications();
}

function filterApplications() {
    const criticalityFilter = document.getElementById('filterCriticality').value;
    const typeFilter = document.getElementById('filterType').value;
    const assignmentFilter = document.getElementById('filterAssignment').value;
    const searchFilter = document.getElementById('searchApp').value.toLowerCase();

    const rows = document.querySelectorAll('#appsTable tbody tr');
    console.log('Filtering with:', { criticalityFilter, typeFilter, assignmentFilter, searchFilter });

    let visibleCount = 0;

    rows.forEach(row => {
        const criticalityCell = row.cells[4];
        const typeCell = row.cells[3];
        const assignmentCell = row.cells[8];
        const appIdCell = row.cells[1];
        const nameCell = row.cells[2];

        // Get the actual values from the table cells
        const criticality = criticalityCell.textContent.trim().toLowerCase();
        const type = typeCell.textContent.trim().toLowerCase().replace(' ', '_');
        const assignment = assignmentCell.textContent.trim().toLowerCase();
        const appId = appIdCell.textContent.trim().toLowerCase();
        const name = nameCell.textContent.trim().toLowerCase();

        console.log('Row data:', { criticality, type, assignment, appId, name });

        // Apply filters
        const criticalityMatch = !criticalityFilter || criticality === criticalityFilter;
        const typeMatch = !typeFilter || type === typeFilter;
        
        // Fix assignment filter logic
        let assignmentMatch = true;
        if (assignmentFilter === 'assigned') {
            assignmentMatch = assignment !== 'unassigned';
        } else if (assignmentFilter === 'unassigned') {
            assignmentMatch = assignment === 'unassigned';
        }
        
        const searchMatch = !searchFilter || 
            appId.includes(searchFilter) || 
            name.includes(searchFilter);

        const shouldShow = criticalityMatch && typeMatch && assignmentMatch && searchMatch;
        
        console.log('Filter results:', { criticalityMatch, typeMatch, assignmentMatch, searchMatch, shouldShow });
        
        row.style.display = shouldShow ? '' : 'none';
        
        if (shouldShow) visibleCount++;
    });

    console.log(`Filter complete. ${visibleCount} applications visible.`);
}


function updateAppActionButtons() {
    const checkedBoxes = document.querySelectorAll('.app-checkbox:checked');
    const hasSelection = checkedBoxes.length > 0;
    
    const updateBtn = document.getElementById('updateAppBtn');
    const deleteBtn = document.getElementById('deleteAppBtn');
    
    if (updateBtn) updateBtn.disabled = !hasSelection;
    if (deleteBtn) deleteBtn.disabled = !hasSelection;
}

function addApplication(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    // Basic validation
    if (!data.app_id || !data.cpu_demand || !data.ram_demand || !data.storage_demand) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Convert number fields
    data.cpu_demand = parseFloat(data.cpu_demand);
    data.ram_demand = parseFloat(data.ram_demand);
    data.storage_demand = parseFloat(data.storage_demand);
    data.server_id = data.server_id ? parseInt(data.server_id) : null;
    
    fetch('api/applications.php?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            // Check if there's a warning message
            if (result.warning) {
                const proceed = confirm(`Warning: ${result.message}\n\nDo you want to proceed anyway?`);
                if (!proceed) {
                    return; // Don't close modal or reload if user cancels
                }
            }
            
            alert('Application added successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('addAppModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error adding application:', error);
        alert('Error adding application: ' + error.message);
    });
}

function updateApplication(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    // Basic validation
    if (!data.app_id || !data.cpu_demand || !data.ram_demand || !data.storage_demand) {
        alert('Please fill in all required fields');
        return;
    }
    
    // Convert number fields
    data.id = parseInt(data.id);
    data.cpu_demand = parseFloat(data.cpu_demand);
    data.ram_demand = parseFloat(data.ram_demand);
    data.storage_demand = parseFloat(data.storage_demand);
    data.server_id = data.server_id ? parseInt(data.server_id) : null;
    
    fetch('api/applications.php?action=update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            // Check if there's a warning message
            if (result.warning) {
                const proceed = confirm(`Warning: ${result.message}\n\nDo you want to proceed anyway?`);
                if (!proceed) {
                    return; // Don't close modal or reload if user cancels
                }
            }
            
            alert('Application updated successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('updateAppModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error updating application:', error);
        alert('Error updating application: ' + error.message);
    });
}

// Add these new functions for update functionality
function showUpdateAppModal() {
    const checkedBoxes = document.querySelectorAll('.app-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one application to update');
        return;
    }
    
    if (checkedBoxes.length > 1) {
        alert('Please select only one application to update at a time');
        return;
    }
    
    const appId = checkedBoxes[0].value;
    loadAppForEdit(appId);
}

function loadAppForEdit(appId) {
    fetch(`api/applications.php?action=get_app&app_id=${appId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(result => {
            if(result.success) {
                populateUpdateAppForm(result.application);
                const modalElement = document.getElementById('updateAppModal');
                if (modalElement) {
                    new bootstrap.Modal(modalElement).show();
                }
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error loading application for edit:', error);
            alert('Error loading application: ' + error.message);
        });
}

function populateUpdateAppForm(app) {
    const form = document.getElementById('updateAppForm');
    if (!form) return;
    
    // Set hidden application ID
    form.querySelector('[name="id"]').value = app.id;
    
    // Populate form fields
    form.querySelector('[name="app_id"]').value = app.app_id;
    form.querySelector('[name="name"]').value = app.name || '';
    form.querySelector('[name="type"]').value = app.type;
    form.querySelector('[name="criticality"]').value = app.criticality;
    form.querySelector('[name="cpu_demand"]').value = app.cpu_demand;
    form.querySelector('[name="ram_demand"]').value = app.ram_demand;
    form.querySelector('[name="storage_demand"]').value = app.storage_demand;
    form.querySelector('[name="server_id"]').value = app.server_id || '';
    form.querySelector('[name="status"]').value = app.status;
}

function showAppDeleteConfirm() {
    const checkedBoxes = document.querySelectorAll('.app-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one application to delete');
        return;
    }
    
    const confirmAppDelete = document.getElementById('confirmAppDelete');
    const confirmAppDeleteBtn = document.getElementById('confirmAppDeleteBtn');
    
    if (confirmAppDelete) confirmAppDelete.checked = false;
    if (confirmAppDeleteBtn) confirmAppDeleteBtn.disabled = true;
    
    const modalElement = document.getElementById('deleteAppConfirmModal');
    if (modalElement) {
        new bootstrap.Modal(modalElement).show();
    }
}

function deleteApplications() {
    const checkedBoxes = document.querySelectorAll('.app-checkbox:checked');
    const appIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (appIds.length === 0) {
        alert('No applications selected for deletion');
        return;
    }
    
    fetch('api/applications.php?action=delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ ids: appIds })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if(result.success) {
            alert('Applications deleted successfully!');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteAppConfirmModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error deleting applications:', error);
        alert('Error deleting applications: ' + error.message);
    });
}

function inspectApplication(appId) {
    fetch(`api/applications.php?action=inspect&app_id=${appId}`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(result => {
            if(result.success) {
                displayAppInspectContent(result.application);
                const inspectSection = document.getElementById('inspectAppSection');
                if (inspectSection) {
                    inspectSection.style.display = 'block';
                    inspectSection.scrollIntoView({ behavior: 'smooth' });
                }
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error inspecting application:', error);
            alert('Error inspecting application: ' + error.message);
        });
}

function displayAppInspectContent(app) {
    let html = `
        <div class="row">
            <div class="col-md-6">
                <h6>Application Details</h6>
                <table class="table table-sm">
                    <tr><th>Application ID:</th><td>${app.app_id}</td></tr>
                    <tr><th>Name:</th><td>${app.name || 'N/A'}</td></tr>
                    <tr><th>Type:</th><td>${app.type.replace('_', ' ').toUpperCase()}</td></tr>
                    <tr><th>Criticality:</th><td><span class="badge bg-${getCriticalityBadgeColor(app.criticality)}">${app.criticality}</span></td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-${app.status === 'running' ? 'success' : 'danger'}">${app.status}</span></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Resource Demands</h6>
                <table class="table table-sm">
                    <tr><th>CPU Demand:</th><td>${app.cpu_demand} cores</td></tr>
                    <tr><th>RAM Demand:</th><td>${app.ram_demand} GB</td></tr>
                    <tr><th>Storage Demand:</th><td>${app.storage_demand} GB</td></tr>
                    <tr><th>Assigned Server:</th><td>${app.server_id ? app.server_id : 'Unassigned'}</td></tr>
                </table>
            </div>
        </div>
    `;
    
    // If application is assigned to a server, show resource comparison and impact
    if (app.server_id && app.cpu_total) {
        const cpuUtil = ((app.cpu_demand / app.cpu_total) * 100).toFixed(1);
        const ramUtil = ((app.ram_demand / app.ram_total) * 100).toFixed(1);
        const storageUtil = ((app.storage_demand / app.storage_total) * 100).toFixed(1);
        
        // Calculate server resource impact (only if application is running)
        if (app.status === 'running') {
            const serverCpuAvailable = app.cpu_total - app.cpu_used;
            const serverRamAvailable = app.ram_total - app.ram_used;
            const serverStorageAvailable = app.storage_total - app.storage_used;
            
            const cpuUtilAfter = (((app.cpu_used + app.cpu_demand) / app.cpu_total) * 100).toFixed(1);
            const ramUtilAfter = (((app.ram_used + app.ram_demand) / app.ram_total) * 100).toFixed(1);
            const storageUtilAfter = (((app.storage_used + app.storage_demand) / app.storage_total) * 100).toFixed(1);
            
            html += `
                <div class="row mt-4">
                    <div class="col-12">
                        <h6>Server Resource Impact (Current Running State)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Resource</th>
                                        <th>Application Demand</th>
                                        <th>Server Available</th>
                                        <th>Current Utilization</th>
                                        <th>Utilization After</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>CPU (cores)</td>
                                        <td>${app.cpu_demand}</td>
                                        <td>${serverCpuAvailable.toFixed(1)}</td>
                                        <td>${((app.cpu_used / app.cpu_total) * 100).toFixed(1)}%</td>
                                        <td>${cpuUtilAfter}%</td>
                                        <td><span class="badge bg-${serverCpuAvailable >= app.cpu_demand ? 'success' : 'danger'}">${serverCpuAvailable >= app.cpu_demand ? 'Sufficient' : 'Insufficient'}</span></td>
                                    </tr>
                                    <tr>
                                        <td>RAM (GB)</td>
                                        <td>${app.ram_demand}</td>
                                        <td>${serverRamAvailable.toFixed(1)}</td>
                                        <td>${((app.ram_used / app.ram_total) * 100).toFixed(1)}%</td>
                                        <td>${ramUtilAfter}%</td>
                                        <td><span class="badge bg-${serverRamAvailable >= app.ram_demand ? 'success' : 'danger'}">${serverRamAvailable >= app.ram_demand ? 'Sufficient' : 'Insufficient'}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Storage (GB)</td>
                                        <td>${app.storage_demand}</td>
                                        <td>${serverStorageAvailable.toFixed(1)}</td>
                                        <td>${((app.storage_used / app.storage_total) * 100).toFixed(1)}%</td>
                                        <td>${storageUtilAfter}%</td>
                                        <td><span class="badge bg-${serverStorageAvailable >= app.storage_demand ? 'success' : 'danger'}">${serverStorageAvailable >= app.storage_demand ? 'Sufficient' : 'Insufficient'}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        } else {
            html += `
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> 
                            This application is currently <strong>${app.status}</strong> and not consuming server resources.
                            Resource impact will apply when status is changed to "Running".
                        </div>
                    </div>
                </div>
            `;
        }
        
        html += `
            <div class="row mt-4">
                <div class="col-12">
                    <h6>Resource Demand vs Server Capacity</h6>
                    <div class="chart-container">
                        <canvas id="appResourceChart"></canvas>
                    </div>
                </div>
            </div>
        `;
    }
    
    const inspectContent = document.getElementById('inspectAppContent');
    if (inspectContent) {
        inspectContent.innerHTML = html;
        
        // Initialize chart after content is loaded
        if (app.server_id && app.cpu_total) {
            setTimeout(() => {
                initializeAppResourceChart(app);
            }, 100);
        }
    }
}

function initializeAppResourceChart(app) {
    const ctx = document.getElementById('appResourceChart');
    if (!ctx) return;
    
    const datasets = [
        {
            label: 'Application Demand',
            data: [app.cpu_demand, app.ram_demand, app.storage_demand],
            backgroundColor: chartConfig.colors.danger,
            borderColor: chartConfig.colors.danger.replace('0.8', '1'),
            borderWidth: 2,
            borderRadius: 8,
        },
        {
            label: 'Server Capacity',
            data: [app.cpu_total, app.ram_total, app.storage_total],
            backgroundColor: chartConfig.colors.primary,
            borderColor: chartConfig.colors.primary.replace('0.8', '1'),
            borderWidth: 2,
            borderRadius: 8,
        }
    ];
    
    if (app.status === 'running') {
        datasets.push(
            {
                label: 'Server Currently Used',
                data: [app.cpu_used, app.ram_used, app.storage_used],
                backgroundColor: chartConfig.colors.warning,
                borderColor: chartConfig.colors.warning.replace('0.8', '1'),
                borderWidth: 2,
                borderRadius: 8,
            },
            {
                label: 'Server Available',
                data: [app.cpu_total - app.cpu_used, app.ram_total - app.ram_used, app.storage_total - app.storage_used],
                backgroundColor: chartConfig.colors.success,
                borderColor: chartConfig.colors.success.replace('0.8', '1'),
                borderWidth: 2,
                borderRadius: 8,
            }
        );
    }
    
    window.appResourceChart = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['CPU (cores)', 'RAM (GB)', 'Storage (GB)'],
            datasets: datasets
        },
        options: {
            ...chartConfig.commonOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Resource Units',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 11
                        }
                    },
                    title: {
                        display: true,
                        text: 'Resource Types',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            },
            plugins: {
                ...chartConfig.commonOptions.plugins,
                title: {
                    display: true,
                    text: 'Resource Demand vs Server Capacity',
                    font: {
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                        size: 16,
                        weight: '700'
                    },
                    padding: 20
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.dataset.label || '';
                            const value = context.parsed.y;
                            let unit = '';
                            
                            if (context.label.includes('CPU')) {
                                unit = ' cores';
                            } else if (context.label.includes('RAM') || context.label.includes('Storage')) {
                                unit = ' GB';
                            }
                            
                            return `${label}: ${value.toFixed(1)}${unit}`;
                        }
                    }
                }
            },
            barPercentage: 0.7,
            categoryPercentage: 0.8
        }
    });
}

function exportInspectAppData(format) {
    const inspectContent = document.getElementById('inspectAppContent');
    if (inspectContent && inspectContent.innerHTML.includes('Application Details')) {
        // Extract application ID from inspect content
        const appIdMatch = inspectContent.innerHTML.match(/Application ID:.*?<td>([^<]+)</);
        if (appIdMatch && appIdMatch[1]) {
            window.location.href = `api/export.php?type=application_inspect&format=${format}&app_id=${appIdMatch[1].trim()}`;
        } else {
            alert('Unable to export inspect data: Application ID not found');
        }
    } else {
        alert('No application inspection data available to export');
    }
}

// Enhanced Metrics Dashboard with Progress Labels
class MetricsDashboard {
    constructor() {
        this.metricsData = {
            servers: { current: 0, previous: 0 },
            workloads: { current: 0, previous: 0 },
            cpu: { current: 0, previous: 0 },
            ram: { current: 0, previous: 0 }
        };
        this.init();
    }

    init() {
        this.loadInitialData();
        this.setupRealTimeUpdates();
    }

    async loadInitialData() {
        try {
            // Get current values from PHP (already displayed)
            this.metricsData.cpu.current = this.getCurrentCPUValue();
            this.metricsData.ram.current = this.getCurrentRAMValue();
            
            // Fetch previous values for trend calculation
            const utilizationData = await this.fetchUtilizationData();
            
            this.metricsData.cpu.previous = utilizationData.cpu_previous || this.metricsData.cpu.current - 2;
            this.metricsData.ram.previous = utilizationData.ram_previous || this.metricsData.ram.current - 1;

            // Update trends and progress
            this.calculateTrends();
            this.updateProgressBars();

        } catch (error) {
            console.error('Error loading metrics data:', error);
            this.setFallbackValues();
        }
    }

    getCurrentCPUValue() {
        const cpuElement = document.querySelector('.metric-card-premium.warning .metric-value');
        return cpuElement ? parseInt(cpuElement.textContent) : 0;
    }

    getCurrentRAMValue() {
        const ramElement = document.querySelector('.metric-card-premium.info .metric-value');
        return ramElement ? parseInt(ramElement.textContent) : 0;
    }

    async fetchUtilizationData() {
        try {
            const response = await fetch('api/servers.php?action=utilization_metrics');
            if (response.ok) {
                return await response.json();
            }
            throw new Error('Failed to fetch utilization data');
        } catch (error) {
            // Return fallback data if API fails
            return {
                cpu_previous: this.metricsData.cpu.current - 2,
                ram_previous: this.metricsData.ram.current - 1
            };
        }
    }

    calculateTrends() {
        const trends = {};
        
        // Calculate CPU trend
        const cpuChange = this.metricsData.cpu.current - this.metricsData.cpu.previous;
        const cpuPercentage = this.metricsData.cpu.previous > 0 ? 
            Math.abs((cpuChange / this.metricsData.cpu.previous) * 100) : 0;
        
        trends.cpu = {
            change: cpuChange,
            percentage: cpuPercentage.toFixed(1),
            direction: cpuChange > 0 ? 'up' : cpuChange < 0 ? 'down' : 'neutral',
            isPositive: cpuChange <= 0 // Lower utilization is better
        };

        // Calculate RAM trend
        const ramChange = this.metricsData.ram.current - this.metricsData.ram.previous;
        const ramPercentage = this.metricsData.ram.previous > 0 ? 
            Math.abs((ramChange / this.metricsData.ram.previous) * 100) : 0;
        
        trends.ram = {
            change: ramChange,
            percentage: ramPercentage.toFixed(1),
            direction: ramChange > 0 ? 'up' : ramChange < 0 ? 'down' : 'neutral',
            isPositive: ramChange <= 0 // Lower utilization is better
        };

        this.trends = trends;
        this.updateTrendIndicators();
    }

    updateTrendIndicators() {
        // Update CPU trend
        const cpuTrendElement = document.querySelector('.metric-card-premium.warning .metric-trend');
        if (cpuTrendElement && this.trends.cpu) {
            const trend = this.trends.cpu;
            
            cpuTrendElement.className = 'metric-trend';
            cpuTrendElement.classList.add(`trend-${trend.direction}`);
            if (!trend.isPositive) {
                cpuTrendElement.classList.add('trend-negative');
            }

            const icon = trend.direction === 'up' ? 'fa-arrow-up' : 
                        trend.direction === 'down' ? 'fa-arrow-down' : 'fa-minus';
            
            const sign = trend.direction === 'up' ? '+' : 
                        trend.direction === 'down' ? '-' : '';
            
            cpuTrendElement.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${sign}${trend.percentage}%</span>
            `;

            cpuTrendElement.title = `CPU utilization ${trend.direction === 'up' ? 'increased' : trend.direction === 'down' ? 'decreased' : 'unchanged'} by ${Math.abs(trend.change).toFixed(1)}%`;
        }

        // Update RAM trend
        const ramTrendElement = document.querySelector('.metric-card-premium.info .metric-trend');
        if (ramTrendElement && this.trends.ram) {
            const trend = this.trends.ram;
            
            ramTrendElement.className = 'metric-trend';
            ramTrendElement.classList.add(`trend-${trend.direction}`);
            if (!trend.isPositive) {
                ramTrendElement.classList.add('trend-negative');
            }

            const icon = trend.direction === 'up' ? 'fa-arrow-up' : 
                        trend.direction === 'down' ? 'fa-arrow-down' : 'fa-minus';
            
            const sign = trend.direction === 'up' ? '+' : 
                        trend.direction === 'down' ? '-' : '';
            
            ramTrendElement.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${sign}${trend.percentage}%</span>
            `;

            ramTrendElement.title = `RAM utilization ${trend.direction === 'up' ? 'increased' : trend.direction === 'down' ? 'decreased' : 'unchanged'} by ${Math.abs(trend.change).toFixed(1)}%`;
        }
    }

    updateProgressBars() {
        // Update CPU progress bar and label
        const cpuProgress = document.querySelector('.metric-card-premium.warning .progress-bar');
        const cpuLabel = document.querySelector('.metric-card-premium.warning .progress-label span:last-child');
        
        if (cpuProgress && cpuLabel) {
            const cpuUtil = this.metricsData.cpu.current;
            cpuProgress.style.width = `${cpuUtil}%`;
            cpuLabel.textContent = `${cpuUtil}%`;
            
            // Update CSS variable for animations
            document.documentElement.style.setProperty('--cpu-util', `${cpuUtil}%`);
        }

        // Update RAM progress bar and label
        const ramProgress = document.querySelector('.metric-card-premium.info .progress-bar');
        const ramLabel = document.querySelector('.metric-card-premium.info .progress-label span:last-child');
        
        if (ramProgress && ramLabel) {
            const ramUtil = this.metricsData.ram.current;
            ramProgress.style.width = `${ramUtil}%`;
            ramLabel.textContent = `${ramUtil}%`;
            
            // Update CSS variable for animations
            document.documentElement.style.setProperty('--ram-util', `${ramUtil}%`);
        }
    }

    setupRealTimeUpdates() {
        // Set up periodic updates (every 30 seconds)
        setInterval(() => {
            this.loadInitialData();
        }, 30000);

        // Listen for utilization updates
        document.addEventListener('utilizationUpdated', () => this.loadInitialData());
    }

    setFallbackValues() {
        console.log('Using fallback values for utilization metrics');
        
        // Use current displayed values with slight variations for trends
        this.metricsData.cpu.previous = Math.max(0, this.metricsData.cpu.current - 2);
        this.metricsData.ram.previous = Math.max(0, this.metricsData.ram.current - 1);

        this.calculateTrends();
        this.updateProgressBars();
    }

    refresh() {
        this.loadInitialData();
    }
}

// Update your main DOMContentLoaded to include application management
document.addEventListener('DOMContentLoaded', function() {
    console.log('Virtualization Management System initialized');
    
    // Overview page functionality
    if (document.getElementById('serverInsightsChart')) {
        console.log('Initializing Overview page');
        initializeOverviewPage();
    }

    // Server management page functionality
    if (document.getElementById('serverUtilizationChart')) {
        console.log('Initializing Server Management page');
        initializeServerManagementPage();
    }

    // Application management page functionality
    if (document.getElementById('appsTable')) {
        console.log('Initializing Application Management page');
        initializeApplicationManagement();
    }

     // Add event listeners for aggregate export buttons
    const exportAggregateCSV = document.getElementById('exportAggregateCSV');
    const exportAggregatePDF = document.getElementById('exportAggregatePDF');
    
    if (exportAggregateCSV) {
        exportAggregateCSV.addEventListener('click', exportAggregateCSVHandler);
    }
    if (exportAggregatePDF) {
        exportAggregatePDF.addEventListener('click', exportAggregatePDFHandler);
    }

    setTimeout(() => {
        window.metricsDashboard = new MetricsDashboard();
    }, 100);
});

// Utility function to refresh metrics
function refreshMetrics() {
    if (window.metricsDashboard) {
        window.metricsDashboard.refresh();
    }
}

// Trigger utilization updates from other parts of the system
function triggerUtilizationUpdate() {
    document.dispatchEvent(new CustomEvent('utilizationUpdated'));
}

// Bulk Import Handlers
function initializeBulkImport() {
    const bulkImportForm = document.getElementById('bulkImportForm');
    const bulkImportAppForm = document.getElementById('bulkImportAppForm');
    
    if (bulkImportForm) {
        bulkImportForm.addEventListener('submit', handleBulkImportServers);
    }
    
    if (bulkImportAppForm) {
        bulkImportAppForm.addEventListener('submit', handleBulkImportApplications);
    }
}

function handleBulkImportServers(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Importing...';
    
    fetch('api/servers.php?action=bulk_import', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Show detailed results
            let message = result.message;
            if (result.results.errors && result.results.errors.length > 0) {
                message += '\n\nErrors:\n' + result.results.errors.slice(0, 5).join('\n');
                if (result.results.errors.length > 5) {
                    message += `\n... and ${result.results.errors.length - 5} more errors`;
                }
            }
            
            alert(message);
            
            // Close modal and reload page
            const modal = bootstrap.Modal.getInstance(document.getElementById('bulkImportModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            throw new Error(result.message);
        }
    })
    .catch(error => {
        console.error('Error during bulk import:', error);
        alert('Bulk import failed: ' + error.message);
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

function handleBulkImportApplications(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Importing...';
    
    fetch('api/applications.php?action=bulk_import', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Show detailed results
            let message = result.message;
            if (result.results.errors && result.results.errors.length > 0) {
                message += '\n\nErrors:\n' + result.results.errors.slice(0, 5).join('\n');
                if (result.results.errors.length > 5) {
                    message += `\n... and ${result.results.errors.length - 5} more errors`;
                }
            }
            if (result.results.warnings && result.results.warnings.length > 0) {
                message += '\n\nWarnings:\n' + result.results.warnings.slice(0, 5).join('\n');
                if (result.results.warnings.length > 5) {
                    message += `\n... and ${result.results.warnings.length - 5} more warnings`;
                }
            }
            
            alert(message);
            
            // Close modal and reload page
            const modal = bootstrap.Modal.getInstance(document.getElementById('bulkImportAppModal'));
            if (modal) modal.hide();
            location.reload();
        } else {
            throw new Error(result.message);
        }
    })
    .catch(error => {
        console.error('Error during bulk import:', error);
        alert('Bulk import failed: ' + error.message);
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

// Enhanced file upload validation
function initializeFileUploadValidation() {
    const serverFileInput = document.querySelector('#bulkImportForm input[type="file"]');
    const appFileInput = document.querySelector('#bulkImportAppForm input[type="file"]');
    
    [serverFileInput, appFileInput].forEach(input => {
        if (input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (max 10MB)
                    if (file.size > 10 * 1024 * 1024) {
                        alert('File size must be less than 10MB');
                        e.target.value = '';
                        return;
                    }
                    
                    // Validate file type
                    const fileName = file.name.toLowerCase();
                    if (!fileName.endsWith('.csv')) {
                        alert('Please select a CSV file');
                        e.target.value = '';
                        return;
                    }
                    
                    // Preview file info
                    const formGroup = e.target.closest('.mb-3');
                    let fileInfo = formGroup.querySelector('.file-info');
                    if (!fileInfo) {
                        fileInfo = document.createElement('div');
                        fileInfo.className = 'file-info small text-muted mt-1';
                        formGroup.appendChild(fileInfo);
                    }
                    fileInfo.textContent = `Selected: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                }
            });
        }
    });
}