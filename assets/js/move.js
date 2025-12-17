// Move VMs & Applications JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeMovePage();
});

function initializeMovePage() {
    loadThresholdSettings();
    initializeMoveEventListeners();
    initializeButtonStates();
}

function loadThresholdSettings() {
    fetch('api/move.php?action=get_thresholds')
        .then(response => response.json())
        .then(result => {
            if(result.success) {
                populateThresholdForm(result.thresholds);
            }
        })
        .catch(error => {
            console.error('Error loading threshold settings:', error);
        });
}

function populateThresholdForm(thresholds) {
    const form = document.getElementById('thresholdForm');
    if (!form) return;
    
    form.querySelector('[name="cpu_warn"]').value = thresholds.cpu_warn;
    form.querySelector('[name="cpu_block"]').value = thresholds.cpu_block;
    form.querySelector('[name="ram_warn"]').value = thresholds.ram_warn;
    form.querySelector('[name="ram_block"]').value = thresholds.ram_block;
    form.querySelector('[name="storage_warn"]').value = thresholds.storage_warn;
    form.querySelector('[name="storage_block"]').value = thresholds.storage_block;
}

function initializeMoveEventListeners() {
    // Threshold form
    const thresholdForm = document.getElementById('thresholdForm');
    if (thresholdForm) {
        thresholdForm.addEventListener('submit', updateThresholds);
    }
    
    // Reset thresholds button
    const resetThresholdsBtn = document.getElementById('resetThresholds');
    if (resetThresholdsBtn) {
        resetThresholdsBtn.addEventListener('click', resetThresholds);
    }
    
    // Application move
    const previewMoveAppBtn = document.getElementById('previewMoveApp');
    const moveAppForm = document.getElementById('moveAppForm');
    
    if (previewMoveAppBtn) {
        previewMoveAppBtn.addEventListener('click', previewMoveApplication);
    }
    if (moveAppForm) {
        moveAppForm.addEventListener('submit', moveApplication);
    }
    
    // VM move
    const previewMoveVmBtn = document.getElementById('previewMoveVm');
    const moveVmForm = document.getElementById('moveVmForm');
    
    if (previewMoveVmBtn) {
        previewMoveVmBtn.addEventListener('click', previewMoveVM);
    }
    if (moveVmForm) {
        moveVmForm.addEventListener('submit', moveVM);
    }
    
    // Confirm move button
    const confirmMoveBtn = document.getElementById('confirmMoveBtn');
    if (confirmMoveBtn) {
        confirmMoveBtn.addEventListener('click', executeConfirmedMove);
    }
}

function updateThresholds(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    
    // Convert to numbers
    Object.keys(data).forEach(key => {
        data[key] = parseFloat(data[key]);
    });
    
    fetch('api/move.php?action=update_thresholds', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if(result.success) {
            alert('Threshold settings updated successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error updating thresholds:', error);
        alert('Error updating thresholds: ' + error.message);
    });
}

function resetThresholds() {
    const defaultThresholds = {
        cpu_warn: 85.00,
        cpu_block: 95.00,
        ram_warn: 85.00,
        ram_block: 95.00,
        storage_warn: 85.00,
        storage_block: 95.00
    };
    
    populateThresholdForm(defaultThresholds);
    
    // Auto-submit the form
    const thresholdForm = document.getElementById('thresholdForm');
    if (thresholdForm) {
        const submitEvent = new Event('submit', { cancelable: true });
        thresholdForm.dispatchEvent(submitEvent);
    }
}

function previewMoveApplication() {
    const appSelect = document.getElementById('applicationSelect');
    const targetServerSelect = document.getElementById('targetServerSelect');
    
    if (!appSelect.value || !targetServerSelect.value) {
        alert('Please select both an application and a target server');
        return;
    }
    
    const data = {
        application_id: appSelect.value,
        target_server_id: targetServerSelect.value
    };
    
    fetch('api/move.php?action=preview_move_app', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if(result.success) {
            // Store the validation result for later use
            window.lastAppValidation = result.validation;
            displayMoveAppPreview(result);
        } else {
            alert('Error: ' + result.message);
            window.lastAppValidation = null;
        }
    })
    .catch(error => {
        console.error('Error previewing move:', error);
        alert('Error previewing move: ' + error.message);
        window.lastAppValidation = null;
    });
}

function displayMoveAppPreview(result) {
    const previewDiv = document.getElementById('moveAppPreview');
    const resultDiv = document.getElementById('previewAppResult');
    const moveAppBtn = document.getElementById('moveAppBtn');
    
    if (!previewDiv || !resultDiv) return;
    
    const app = result.application;
    const targetServer = result.targetServer;
    const validation = result.validation;
    
    let html = '';
    let alertClass = '';
    
    if (validation.isPossible) {
        alertClass = 'alert-success preview-valid';
        html = `<div class="alert ${alertClass}">
                    <h6><i class="fas fa-check-circle"></i> Move is Possible</h6>
                    <p>Application <strong>${app.app_id}</strong> can be moved to server <strong>${targetServer.server_id}</strong></p>
        `;
        
        if (validation.warnings.length > 0) {
            html += `<div class="mt-2">
                        <strong>Warnings:</strong>
                        <ul class="mb-0">`;
            validation.warnings.forEach(warning => {
                html += `<li>${warning}</li>`;
            });
            html += `</ul></div>`;
        }
        
        html += `<div class="mt-2">
                    <strong>Resource Utilization After Move:</strong>
                    <ul class="mb-0">
                        <li>CPU: ${validation.utilization.cpu}%</li>
                        <li>RAM: ${validation.utilization.ram}%</li>
                        <li>Storage: ${validation.utilization.storage}%</li>
                    </ul>
                 </div>`;
        
        html += `</div>`;
        
        // Enable the move button and update its appearance
        if (moveAppBtn) {
            moveAppBtn.disabled = false;
            moveAppBtn.classList.remove('preview-required', 'btn-secondary');
            moveAppBtn.classList.add('preview-valid', 'btn-success');
            moveAppBtn.innerHTML = '<i class="fas fa-exchange-alt"></i> Move Application';
        }
    } else {
        alertClass = 'alert-danger preview-invalid';
        html = `<div class="alert ${alertClass}">
                    <h6><i class="fas fa-times-circle"></i> Move Not Possible</h6>
                    <p>Application <strong>${app.app_id}</strong> cannot be moved to server <strong>${targetServer.server_id}</strong></p>
                    <strong>Reasons:</strong>
                    <ul class="mb-0">`;
        validation.errors.forEach(error => {
            html += `<li>${error}</li>`;
        });
        html += `</ul></div>`;
        
        // Disable the move button and update its appearance
        if (moveAppBtn) {
            moveAppBtn.disabled = true;
            moveAppBtn.classList.remove('preview-valid', 'btn-success');
            moveAppBtn.classList.add('preview-required', 'btn-secondary');
            moveAppBtn.innerHTML = '<i class="fas fa-ban"></i> Move Blocked';
        }
    }
    
    resultDiv.innerHTML = html;
    previewDiv.style.display = 'block';
    
    // Scroll to preview results for better UX
    previewDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function previewMoveVM() {
    const sourceServerSelect = document.getElementById('sourceServerSelect');
    const targetServerSelect = document.getElementById('targetVmServerSelect');
    const moveOptionSelect = document.getElementById('moveOptionSelect');
    
    if (!sourceServerSelect.value || !targetServerSelect.value) {
        alert('Please select both a source VM and a target server');
        return;
    }
    
    const data = {
        source_server_id: sourceServerSelect.value,
        target_server_id: targetServerSelect.value,
        move_option: moveOptionSelect.value
    };
    
    fetch('api/move.php?action=preview_move_vm', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if(result.success) {
            // Store the validation result for later use
            window.lastVmValidation = result.validation;
            displayMoveVMPreview(result);
        } else {
            alert('Error: ' + result.message);
            window.lastVmValidation = null;
        }
    })
    .catch(error => {
        console.error('Error previewing VM move:', error);
        alert('Error previewing VM move: ' + error.message);
        window.lastVmValidation = null;
    });
}

function displayMoveVMPreview(result) {
    const previewDiv = document.getElementById('moveVmPreview');
    const resultDiv = document.getElementById('previewVmResult');
    const moveVmBtn = document.getElementById('moveVmBtn');
    
    if (!previewDiv || !resultDiv) return;
    
    const sourceServer = result.sourceServer;
    const targetServer = result.targetServer;
    const applications = result.applications;
    const moveOption = result.moveOption;
    const validation = result.validation;
    
    let html = '';
    let alertClass = '';
    const moveTypeText = moveOption === 'entire_vm' ? 'Entire Server' : 'Applications Only';
    
    if (validation.isPossible) {
        alertClass = 'alert-success preview-valid';
        html = `<div class="alert ${alertClass}">
                    <h6><i class="fas fa-check-circle"></i> Move is Possible</h6>
                    <p><strong>${moveTypeText}</strong> move from <strong>${sourceServer.server_id}</strong> to <strong>${targetServer.server_id}</strong></p>
                    <p>Applications to move: <strong>${applications.length}</strong></p>
        `;
        
        if (validation.warnings.length > 0) {
            html += `<div class="mt-2">
                        <strong>Warnings:</strong>
                        <ul class="mb-0">`;
            validation.warnings.forEach(warning => {
                html += `<li>${warning}</li>`;
            });
            html += `</ul></div>`;
        }
        
        html += `<div class="mt-2">
                    <strong>Resource Utilization After Move:</strong>
                    <ul class="mb-0">
                        <li>CPU: ${validation.utilization.cpu}%</li>
                        <li>RAM: ${validation.utilization.ram}%</li>
                        <li>Storage: ${validation.utilization.storage}%</li>
                    </ul>
                 </div>`;
        
        // Show applications list
        if (applications.length > 0) {
            html += `<div class="mt-2">
                        <strong>Applications to be moved:</strong>
                        <ul class="mb-0">`;
            applications.forEach(app => {
                html += `<li>${app.app_id} (CPU: ${app.cpu_demand} cores, RAM: ${app.ram_demand} GB, Storage: ${app.storage_demand} GB)</li>`;
            });
            html += `</ul></div>`;
        }
        
        html += `</div>`;
        
        // Enable the move button and update its appearance
        if (moveVmBtn) {
            moveVmBtn.disabled = false;
            moveVmBtn.classList.remove('preview-required', 'btn-secondary');
            moveVmBtn.classList.add('preview-valid', 'btn-success');
            moveVmBtn.innerHTML = '<i class="fas fa-exchange-alt"></i> Move';
        }
    } else {
        alertClass = 'alert-danger preview-invalid';
        html = `<div class="alert ${alertClass}">
                    <h6><i class="fas fa-times-circle"></i> Move Not Possible</h6>
                    <p><strong>${moveTypeText}</strong> move from <strong>${sourceServer.server_id}</strong> to <strong>${targetServer.server_id}</strong></p>
                    <strong>Reasons:</strong>
                    <ul class="mb-0">`;
        validation.errors.forEach(error => {
            html += `<li>${error}</li>`;
        });
        html += `</ul>`;
        
        if (applications.length > 0) {
            html += `<div class="mt-2">
                        <strong>Applications that would be moved:</strong>
                        <ul class="mb-0">`;
            applications.forEach(app => {
                html += `<li>${app.app_id} (CPU: ${app.cpu_demand} cores, RAM: ${app.ram_demand} GB, Storage: ${app.storage_demand} GB)</li>`;
            });
            html += `</ul></div>`;
        }
        
        html += `</div>`;
        
        // Disable the move button and update its appearance
        if (moveVmBtn) {
            moveVmBtn.disabled = true;
            moveVmBtn.classList.remove('preview-valid', 'btn-success');
            moveVmBtn.classList.add('preview-required', 'btn-secondary');
            moveVmBtn.innerHTML = '<i class="fas fa-ban"></i> Move Blocked';
        }
    }
    
    resultDiv.innerHTML = html;
    previewDiv.style.display = 'block';
    
    // Scroll to preview results for better UX
    previewDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function moveApplication(e) {
    e.preventDefault();
    
    const appSelect = document.getElementById('applicationSelect');
    const targetServerSelect = document.getElementById('targetServerSelect');
    
    if (!appSelect.value || !targetServerSelect.value) {
        alert('Please select both an application and a target server');
        return;
    }
    
    // Check if preview has been done and move is possible
    if (!window.lastAppValidation) {
        alert('Please click "Preview Move" first to check if the move is possible');
        return;
    }
    
    if (!window.lastAppValidation.isPossible) {
        alert('Move is not possible based on the preview. Please check the preview results.');
        return;
    }
    
    const selectedOption = appSelect.options[appSelect.selectedIndex];
    const appName = selectedOption.text.split(' - ')[0];
    const targetServer = targetServerSelect.options[targetServerSelect.selectedIndex].text;
    
    // Show confirmation modal
    const modalContent = document.getElementById('confirmMoveContent');
    if (modalContent) {
        let confirmationHtml = `
            <p>Are you sure you want to move application <strong>${appName}</strong> to server <strong>${targetServer}</strong>?</p>
            <p>This action will update the server assignment and recalculate resource utilization.</p>
        `;
        
        // Show warnings if any
        if (window.lastAppValidation.warnings.length > 0) {
            confirmationHtml += `
                <div class="alert alert-warning mt-3">
                    <h6><i class="fas fa-exclamation-triangle"></i> Warnings:</h6>
                    <ul class="mb-0">`;
            window.lastAppValidation.warnings.forEach(warning => {
                confirmationHtml += `<li>${warning}</li>`;
            });
            confirmationHtml += `</ul></div>`;
        }
        
        // Show resource utilization
        confirmationHtml += `
            <div class="alert alert-info mt-3">
                <h6><i class="fas fa-chart-bar"></i> Resource Utilization After Move:</h6>
                <ul class="mb-0">
                    <li>CPU: ${window.lastAppValidation.utilization.cpu}%</li>
                    <li>RAM: ${window.lastAppValidation.utilization.ram}%</li>
                    <li>Storage: ${window.lastAppValidation.utilization.storage}%</li>
                </ul>
            </div>
        `;
        
        modalContent.innerHTML = confirmationHtml;
    }
    
    // Store move data for confirmation
    window.pendingMove = {
        type: 'application',
        data: {
            application_id: appSelect.value,
            target_server_id: targetServerSelect.value
        }
    };
    
    const modal = new bootstrap.Modal(document.getElementById('confirmMoveModal'));
    modal.show();
}

function moveVM(e) {
    e.preventDefault();
    
    const sourceServerSelect = document.getElementById('sourceServerSelect');
    const targetServerSelect = document.getElementById('targetVmServerSelect');
    const moveOptionSelect = document.getElementById('moveOptionSelect');
    
    if (!sourceServerSelect.value || !targetServerSelect.value) {
        alert('Please select both a source VM and a target server');
        return;
    }
    
    // Check if preview has been done and move is possible
    if (!window.lastVmValidation) {
        alert('Please click "Preview Move" first to check if the move is possible');
        return;
    }
    
    if (!window.lastVmValidation.isPossible) {
        alert('Move is not possible based on the preview. Please check the preview results.');
        return;
    }
    
    const sourceServer = sourceServerSelect.options[sourceServerSelect.selectedIndex].text;
    const targetServer = targetServerSelect.options[targetServerSelect.selectedIndex].text;
    const moveOption = moveOptionSelect.value;
    const moveTypeText = moveOption === 'entire_vm' ? 'Entire Server' : 'Applications Only';
    
    // Show confirmation modal
    const modalContent = document.getElementById('confirmMoveContent');
    if (modalContent) {
        let confirmationHtml = `
            <p>Are you sure you want to move <strong>${moveTypeText}</strong> from <strong>${sourceServer}</strong> to <strong>${targetServer}</strong>?</p>
            <p>This action will update server assignments and recalculate resource utilization.</p>
        `;
        
        // Show warnings if any
        if (window.lastVmValidation.warnings.length > 0) {
            confirmationHtml += `
                <div class="alert alert-warning mt-3">
                    <h6><i class="fas fa-exclamation-triangle"></i> Warnings:</h6>
                    <ul class="mb-0">`;
            window.lastVmValidation.warnings.forEach(warning => {
                confirmationHtml += `<li>${warning}</li>`;
            });
            confirmationHtml += `</ul></div>`;
        }
        
        // Show resource utilization
        confirmationHtml += `
            <div class="alert alert-info mt-3">
                <h6><i class="fas fa-chart-bar"></i> Resource Utilization After Move:</h6>
                <ul class="mb-0">
                    <li>CPU: ${window.lastVmValidation.utilization.cpu}%</li>
                    <li>RAM: ${window.lastVmValidation.utilization.ram}%</li>
                    <li>Storage: ${window.lastVmValidation.utilization.storage}%</li>
                </ul>
            </div>
        `;
        
        confirmationHtml += `
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Note:</strong> This operation cannot be undone.
            </div>
        `;
        
        modalContent.innerHTML = confirmationHtml;
    }
    
    // Store move data for confirmation
    window.pendingMove = {
        type: 'vm',
        data: {
            source_server_id: sourceServerSelect.value,
            target_server_id: targetServerSelect.value,
            move_option: moveOption
        }
    };
    
    const modal = new bootstrap.Modal(document.getElementById('confirmMoveModal'));
    modal.show();
}

function executeConfirmedMove() {
    if (!window.pendingMove) {
        alert('No move operation pending');
        return;
    }
    
    const moveType = window.pendingMove.type;
    const endpoint = moveType === 'application' ? 'move_application' : 'move_vm';
    
    fetch(`api/move.php?action=${endpoint}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(window.pendingMove.data)
    })
    .then(response => response.json())
    .then(result => {
        if(result.success) {
            alert('Move operation completed successfully!');
            
            // Close the modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmMoveModal'));
            if (modal) modal.hide();
            
            // Reset forms
            if (moveType === 'application') {
                document.getElementById('moveAppForm').reset();
                document.getElementById('moveAppPreview').style.display = 'none';
            } else {
                document.getElementById('moveVmForm').reset();
                document.getElementById('moveVmPreview').style.display = 'none';
            }
            
            // Clear pending move
            window.pendingMove = null;
            
            // Optionally refresh the page to show updated data
            setTimeout(() => {
                location.reload();
            }, 1000);
            
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error executing move:', error);
        alert('Error executing move: ' + error.message);
    });
}

function initializeButtonStates() {
    const moveAppBtn = document.getElementById('moveAppBtn');
    const moveVmBtn = document.getElementById('moveVmBtn');
    
    // Initialize buttons as disabled and styled appropriately
    if (moveAppBtn) {
        moveAppBtn.disabled = true;
        moveAppBtn.classList.add('preview-required', 'move-btn');
        moveAppBtn.innerHTML = '<i class="fas fa-hourglass-half"></i> Preview Required';
    }
    
    if (moveVmBtn) {
        moveVmBtn.disabled = true;
        moveVmBtn.classList.add('preview-required', 'move-btn');
        moveVmBtn.innerHTML = '<i class="fas fa-hourglass-half"></i> Preview Required';
    }
}

// Add application selection change handler to show resource details
document.addEventListener('DOMContentLoaded', function() {
    const appSelect = document.getElementById('applicationSelect');
    if (appSelect) {
        appSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const cpu = selectedOption.getAttribute('data-cpu');
                const ram = selectedOption.getAttribute('data-ram');
                const storage = selectedOption.getAttribute('data-storage');
                const currentServer = selectedOption.getAttribute('data-current-server');
                
                console.log(`Selected App - CPU: ${cpu}, RAM: ${ram}, Storage: ${storage}, Current Server: ${currentServer}`);
            }
        });
    }
});