// History/Logging System JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeHistoryPage();
});

let currentPage = 1;
const itemsPerPage = 50;
let autoRefreshInterval = null;

function initializeHistoryPage() {
    loadHistoryStatistics();
    loadHistoryData();
    initializeHistoryEventListeners();
    startAutoRefresh();
}

function initializeHistoryEventListeners() {
    // Filter buttons
    const applyFiltersBtn = document.getElementById('applyFilters');
    const resetFiltersBtn = document.getElementById('resetFilters');
    
    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', function() {
            currentPage = 1;
            loadHistoryData();
        });
    }
    
    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', resetFilters);
    }
    
    // Auto refresh toggle
    const autoRefreshCheckbox = document.getElementById('autoRefresh');
    if (autoRefreshCheckbox) {
        autoRefreshCheckbox.addEventListener('change', function() {
            if (this.checked) {
                startAutoRefresh();
            } else {
                stopAutoRefresh();
            }
        });
    }
    
    // Export buttons
    const exportHistoryCSV = document.getElementById('exportHistoryCSV');
    const exportHistoryPDF = document.getElementById('exportHistoryPDF');
    
    if (exportHistoryCSV) {
        exportHistoryCSV.addEventListener('click', exportHistoryCSVHandler);
    }
    if (exportHistoryPDF) {
        exportHistoryPDF.addEventListener('click', exportHistoryPDFHandler);
    }
    
    // Enter key in search
    const searchFilter = document.getElementById('searchFilter');
    if (searchFilter) {
        searchFilter.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                currentPage = 1;
                loadHistoryData();
            }
        });
    }
}

function loadHistoryStatistics() {
    fetch('api/history.php?action=get_statistics')
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                updateStatisticsDisplay(result.statistics);
            }
        })
        .catch(error => {
            console.error('Error loading history statistics:', error);
        });
}

function updateStatisticsDisplay(statistics) {
    document.getElementById('totalActivities').textContent = statistics.total_activities;
    document.getElementById('todayActivities').textContent = statistics.today_activities;
    document.getElementById('serverActions').textContent = statistics.server_actions;
    document.getElementById('appActions').textContent = statistics.app_actions;
}

function loadHistoryData() {
    const loadingElement = document.getElementById('historyLoading');
    const tableBody = document.querySelector('#historyTable tbody');
    
    if (loadingElement) loadingElement.style.display = 'block';
    if (tableBody) tableBody.innerHTML = '';
    
    // Build query parameters
    const params = new URLSearchParams({
        page: currentPage,
        limit: itemsPerPage
    });
    
    // Add filters
    const actionTypeFilter = document.getElementById('actionTypeFilter');
    const targetTypeFilter = document.getElementById('targetTypeFilter');
    const dateFromFilter = document.getElementById('dateFromFilter');
    const dateToFilter = document.getElementById('dateToFilter');
    const searchFilter = document.getElementById('searchFilter');
    
    if (actionTypeFilter && actionTypeFilter.value) {
        params.append('action_type', actionTypeFilter.value);
    }
    if (targetTypeFilter && targetTypeFilter.value) {
        params.append('target_type', targetTypeFilter.value);
    }
    if (dateFromFilter && dateFromFilter.value) {
        params.append('date_from', dateFromFilter.value);
    }
    if (dateToFilter && dateToFilter.value) {
        params.append('date_to', dateToFilter.value);
    }
    if (searchFilter && searchFilter.value) {
        params.append('search', searchFilter.value);
    }
    
    const apiUrl = `api/history.php?action=get_history&${params}`;
    console.log('Fetching history from:', apiUrl);
    
    fetch(apiUrl)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            console.log('API Response:', result);
            
            if (loadingElement) loadingElement.style.display = 'none';
            
            if (result.success) {
                console.log('History data received:', result.data);
                console.log('Pagination info:', result.pagination);
                displayHistoryData(result.data);
                updatePagination(result.pagination);
            } else {
                console.error('API returned error:', result.message);
                showHistoryError('Failed to load history data: ' + (result.message || 'Unknown error'));
            }
        })
        .catch(error => {
            if (loadingElement) loadingElement.style.display = 'none';
            console.error('Error loading history data:', error);
            showHistoryError('Error loading history data: ' + error.message);
        });
}

function displayHistoryData(history) {
    const tableBody = document.querySelector('#historyTable tbody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    
    if (history.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-history fa-2x text-muted mb-3"></i>
                    <p class="text-muted">No activity history found</p>
                </td>
            </tr>
        `;
        return;
    }
    
    history.forEach(record => {
        const row = document.createElement('tr');
        
        // Format timestamp
        const timestamp = new Date(record.created_at).toLocaleString();
        
        // Format action type for display
        const actionTypeDisplay = formatActionType(record.action_type);
        const actionTypeClass = getActionTypeClass(record.action_type);
        
        // Format target type
        const targetTypeDisplay = record.target_type ? record.target_type.charAt(0).toUpperCase() + record.target_type.slice(1) : 'N/A';
        
        row.innerHTML = `
            <td>${timestamp}</td>
            <td>
                <span class="badge ${actionTypeClass}">${actionTypeDisplay}</span>
            </td>
            <td>${record.description}</td>
            <td>${targetTypeDisplay}</td>
            <td>${record.target_id || 'N/A'}</td>
            <td>${record.user_id || 'System'}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary view-details" 
                        data-record-id="${record.id}">
                    <i class="fas fa-eye"></i> View
                </button>
            </td>
        `;
        
        tableBody.appendChild(row);
    });
    
    // Add event listeners to view details buttons
    document.querySelectorAll('.view-details').forEach(button => {
        button.addEventListener('click', function() {
            const recordId = this.getAttribute('data-record-id');
            showHistoryDetails(recordId);
        });
    });
}

function formatActionType(actionType) {
    const actionMap = {
        'server_add': 'Server Added',
        'server_update': 'Server Updated',
        'server_delete': 'Server Deleted',
        'app_add': 'Application Added',
        'app_update': 'Application Updated',
        'app_delete': 'Application Deleted',
        'move_app': 'Application Moved',
        'move_vm': 'VM Moved',
        'move_apps_only': 'Applications Moved',
        'bulk_import': 'Bulk Import',
        'bulk_export': 'Bulk Export'
    };
    
    return actionMap[actionType] || actionType.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
}

function getActionTypeClass(actionType) {
    const classMap = {
        'server_add': 'bg-success',
        'app_add': 'bg-success',
        'server_update': 'bg-warning',
        'app_update': 'bg-warning',
        'server_delete': 'bg-danger',
        'app_delete': 'bg-danger',
        'move_app': 'bg-info',
        'move_vm': 'bg-info',
        'move_apps_only': 'bg-info',
        'bulk_import': 'bg-primary',
        'bulk_export': 'bg-primary'
    };
    
    return classMap[actionType] || 'bg-secondary';
}

function updatePagination(pagination) {
    const paginationElement = document.getElementById('historyPagination');
    if (!paginationElement) return;
    
    paginationElement.innerHTML = '';
    
    const totalPages = pagination.total_pages;
    const currentPage = pagination.current_page;
    
    // Previous button
    const prevLi = document.createElement('li');
    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
    prevLi.innerHTML = `
        <a class="page-link" href="#" data-page="${currentPage - 1}">
            <i class="fas fa-chevron-left"></i>
        </a>
    `;
    paginationElement.appendChild(prevLi);
    
    // Page numbers
    const startPage = Math.max(1, currentPage - 2);
    const endPage = Math.min(totalPages, currentPage + 2);
    
    for (let i = startPage; i <= endPage; i++) {
        const pageLi = document.createElement('li');
        pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
        pageLi.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
        paginationElement.appendChild(pageLi);
    }
    
    // Next button
    const nextLi = document.createElement('li');
    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
    nextLi.innerHTML = `
        <a class="page-link" href="#" data-page="${currentPage + 1}">
            <i class="fas fa-chevron-right"></i>
        </a>
    `;
    paginationElement.appendChild(nextLi);
    
    // Add event listeners to pagination links
    paginationElement.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const page = parseInt(this.getAttribute('data-page'));
            if (page && page !== currentPage) {
                currentPage = page;
                loadHistoryData();
            }
        });
    });
}

function resetFilters() {
    document.getElementById('actionTypeFilter').value = '';
    document.getElementById('targetTypeFilter').value = '';
    document.getElementById('dateFromFilter').value = '';
    document.getElementById('dateToFilter').value = '';
    document.getElementById('searchFilter').value = '';
    
    currentPage = 1;
    loadHistoryData();
}

function showHistoryDetails(recordId) {
    // For now, we'll show a simple modal. Later we can fetch detailed record info.
    const modalContent = document.getElementById('historyDetailsContent');
    
    // Find the record in the current dataset (simplified approach)
    // In a real implementation, you might want to fetch the full record from the API
    const recordRow = document.querySelector(`[data-record-id="${recordId}"]`).closest('tr');
    const recordData = {
        timestamp: recordRow.cells[0].textContent,
        actionType: recordRow.cells[1].textContent.trim(),
        description: recordRow.cells[2].textContent,
        targetType: recordRow.cells[3].textContent,
        targetId: recordRow.cells[4].textContent,
        user: recordRow.cells[5].textContent
    };
    
    modalContent.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>Basic Information</h6>
                <table class="table table-sm">
                    <tr><th>Timestamp:</th><td>${recordData.timestamp}</td></tr>
                    <tr><th>Action Type:</th><td>${recordData.actionType}</td></tr>
                    <tr><th>Target Type:</th><td>${recordData.targetType}</td></tr>
                    <tr><th>Target ID:</th><td>${recordData.targetId}</td></tr>
                    <tr><th>User:</th><td>${recordData.user}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Description</h6>
                <div class="alert alert-info">
                    ${recordData.description}
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <h6>Additional Information</h6>
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Full audit trail information is recorded for compliance and debugging purposes.
                </p>
            </div>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('historyDetailsModal'));
    modal.show();
}

function startAutoRefresh() {
    stopAutoRefresh(); // Clear any existing interval
    autoRefreshInterval = setInterval(() => {
        loadHistoryStatistics();
        loadHistoryData();
    }, 30000); // Refresh every 30 seconds
}

function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
        autoRefreshInterval = null;
    }
}

function showHistoryError(message) {
    const tableBody = document.querySelector('#historyTable tbody');
    if (tableBody) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <p>${message}</p>
                </td>
            </tr>
        `;
    }
}

// Replace the placeholder export functions in history.js
function exportHistoryCSVHandler() {
    // Get current filter values
    const actionTypeFilter = document.getElementById('actionTypeFilter');
    const targetTypeFilter = document.getElementById('targetTypeFilter');
    const dateFromFilter = document.getElementById('dateFromFilter');
    const dateToFilter = document.getElementById('dateToFilter');
    const searchFilter = document.getElementById('searchFilter');
    
    // Build query parameters
    const params = new URLSearchParams({
        type: 'history',
        format: 'csv'
    });
    
    if (actionTypeFilter && actionTypeFilter.value) {
        params.append('action_type', actionTypeFilter.value);
    }
    if (targetTypeFilter && targetTypeFilter.value) {
        params.append('target_type', targetTypeFilter.value);
    }
    if (dateFromFilter && dateFromFilter.value) {
        params.append('date_from', dateFromFilter.value);
    }
    if (dateToFilter && dateToFilter.value) {
        params.append('date_to', dateToFilter.value);
    }
    if (searchFilter && searchFilter.value) {
        params.append('search', searchFilter.value);
    }
    
    window.location.href = `api/export.php?${params}`;
}

function exportHistoryPDFHandler() {
    // Get current filter values
    const actionTypeFilter = document.getElementById('actionTypeFilter');
    const targetTypeFilter = document.getElementById('targetTypeFilter');
    const dateFromFilter = document.getElementById('dateFromFilter');
    const dateToFilter = document.getElementById('dateToFilter');
    const searchFilter = document.getElementById('searchFilter');
    
    // Build query parameters
    const params = new URLSearchParams({
        type: 'history',
        format: 'pdf'
    });
    
    if (actionTypeFilter && actionTypeFilter.value) {
        params.append('action_type', actionTypeFilter.value);
    }
    if (targetTypeFilter && targetTypeFilter.value) {
        params.append('target_type', targetTypeFilter.value);
    }
    if (dateFromFilter && dateFromFilter.value) {
        params.append('date_from', dateFromFilter.value);
    }
    if (dateToFilter && dateToFilter.value) {
        params.append('date_to', dateToFilter.value);
    }
    if (searchFilter && searchFilter.value) {
        params.append('search', searchFilter.value);
    }
    
    window.location.href = `api/export.php?${params}`;
}