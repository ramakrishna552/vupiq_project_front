@extends('layouts.user')

@section('content')

<div style="height: 80px; width: 100%; background:#000;"></div>

<section class="faq-hero-wrapper">
    <div class="faq-hero-container d-flex align-items-start justify-content-between">

        <!-- LEFT CONTENT -->
        <div class="faq-content">
            <p class="faq-subtitle">
                PAYMENT LOG
            </p>

            <h1 class="faq-title text-white">
                Clear answers to help you build with confidence.
            </h1>

            <div class="faq-breadcrumb">
                <span>Home</span>
                <span class="mx-2">»</span>
                <span class="active">PAYMENT LOG</span>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="faq-image">
            <img src="{{ asset('images/ai-hand.png') }}" alt="AI Hand">
        </div>

    </div>
</section>

<div style="height: 80px; width: 100%; background:#000;"></div>
<!-- pt -->

<!-- SUPPORT TICKET SECTION -->
<section class="support-ticket-section">
    <div class="support-ticket-container">

        <!-- HEADER -->
        <div class="support-ticket-header">
            <h2 class="support-ticket-title">Support Tickets</h2>

            <div class="support-ticket-actions">
               <button type="button" class=" btn-open-ticket" data-bs-toggle="modal" data-bs-target="#ticketModal">
                    <i class="bi bi-plus-circle me-2"></i>Open Ticket
                </button>
            </div>
        </div>

        <!-- DESKTOP + TABLET TABLE -->
        <div class="support-ticket-table-wrapper">
            <div class="support-ticket-table">

                <div class="table-header-row">
                    <div>Subject</div>
                    <div>Status</div>
                    <div>Priority</div>
                    <div>Last Reply</div>
                    <div>Action</div>
                </div>

                <div class="table-body">
                    <!-- Ticket 1 -->
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="bold">Unable to access dashboard after login</div>
                        </div>
                        <div class="table-cell">
                            <span class="status-badge status-open">Open</span>
                        </div>
                        <div class="table-cell">
                            <span class="priority-badge priority-high">High</span>
                        </div>
                        <div class="table-cell">
                            <div>2 hours ago</div>
                        </div>
                        <div class="table-cell">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="1">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket 2 -->
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="bold">Payment not processed for order #45678</div>
                        </div>
                        <div class="table-cell">
                            <span class="status-badge status-in-progress">In Progress</span>
                        </div>
                        <div class="table-cell">
                            <span class="priority-badge priority-high">High</span>
                        </div>
                        <div class="table-cell">
                            <div>Yesterday, 3:45 PM</div>
                        </div>
                        <div class="table-cell">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="2">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="2">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket 3 -->
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="bold">Data not found in reports</div>
                        </div>
                        <div class="table-cell">
                            <span class="status-badge status-open">Open</span>
                        </div>
                        <div class="table-cell">
                            <span class="priority-badge priority-medium">Medium</span>
                        </div>
                        <div class="table-cell">
                            <div>2 days ago</div>
                        </div>
                        <div class="table-cell">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="3">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="3">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket 4 -->
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="bold">Error when uploading profile picture</div>
                        </div>
                        <div class="table-cell">
                            <span class="status-badge status-resolved">Resolved</span>
                        </div>
                        <div class="table-cell">
                            <span class="priority-badge priority-low">Low</span>
                        </div>
                        <div class="table-cell">
                            <div>5 days ago</div>
                        </div>
                        <div class="table-cell">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="4">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="4">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket 5 -->
                    <div class="table-row">
                        <div class="table-cell">
                            <div class="bold">Unable to reset password</div>
                        </div>
                        <div class="table-cell">
                            <span class="status-badge status-in-progress">In Progress</span>
                        </div>
                        <div class="table-cell">
                            <span class="priority-badge priority-medium">Medium</span>
                        </div>
                        <div class="table-cell">
                            <div>Today, 10:30 AM</div>
                        </div>
                        <div class="table-cell">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="5">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="5">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MOBILE VIEW -->
        <div class="support-ticket-mobile">
            <!-- Mobile Card 1 -->
            <div class="support-ticket-card">
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Subject</span>
                        <span class="info-value bold">Unable to access dashboard after login</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="status-badge status-open">Open</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Priority</span>
                        <span class="info-value">
                            <span class="priority-badge priority-high">High</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Last Reply</span>
                        <span class="info-value">2 hours ago</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Action</span>
                        <span class="info-value">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="1">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Mobile Card 2 -->
            <div class="support-ticket-card">
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Subject</span>
                        <span class="info-value bold">Payment not processed for order #45678</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="status-badge status-in-progress">In Progress</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Priority</span>
                        <span class="info-value">
                            <span class="priority-badge priority-high">High</span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Last Reply</span>
                        <span class="info-value">Yesterday, 3:45 PM</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Action</span>
                        <span class="info-value">
                            <div class="action-icons">
                                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#ticketModal" data-ticket-id="2">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-delete" data-ticket-id="2">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MODAL SECTION -->
<section class="modal-section">
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="display: flex;justify-content:space-between;align-items:center;" >
                    <h5 class="modal-title" id="ticketModalLabel" style="text-align:center;">Open Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="ticketForm">
                        <!-- Subject Field -->
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="Enter ticket subject">
                        </div>
                        
                        <!-- Priority Field -->
                        <div class="mb-3">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        
                        <!-- Message Field -->
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Describe your issue..."></textarea>
                        </div>
                        
                        <!-- Attachment Field -->
                        <div class="mb-3">
                            <div class="attachment-header">
                                <button type="button" class="btn-add-attachment" id="addAttachmentBtn">
                                    <i class="bi bi-plus-circle me-2"></i>Add Attachment
                                </button>
                                <span class="attachment-count">(0/5)</span>
                            </div>
                            <div class="file-upload-info">
                                Max 5 files can be uploaded | Maximum upload size is 12288MB | Allowed File Extensions: .jpg, .jpeg, .png, .pdf, .doc, .docx
                            </div>
                            <div class="file-input-container" id="fileContainer">
                                <!-- File inputs will be added here dynamically -->
                            </div>
                            <div class="selected-files" id="selectedFiles">
                                <!-- Selected files will be displayed here -->
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="display: flex;align-items:center;justify-content:center;">
                    <button type="button" class="submit-btn" id="submitTicket">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript -->
<script>
    // Initialize Bootstrap modal
    var ticketModal = new bootstrap.Modal(document.getElementById('ticketModal'));
    
    // Sample ticket data
    const tickets = [
        {
            id: 1,
            subject: "Unable to access dashboard after login",
            status: "open",
            priority: "high",
            lastReply: "2 hours ago"
        },
        {
            id: 2,
            subject: "Payment not processed for order #45678",
            status: "in-progress",
            priority: "high",
            lastReply: "Yesterday, 3:45 PM"
        },
        {
            id: 3,
            subject: "Data not found in reports",
            status: "open",
            priority: "medium",
            lastReply: "2 days ago"
        },
        {
            id: 4,
            subject: "Error when uploading profile picture",
            status: "resolved",
            priority: "low",
            lastReply: "5 days ago"
        },
        {
            id: 5,
            subject: "Unable to reset password",
            status: "in-progress",
            priority: "medium",
            lastReply: "Today, 10:30 AM"
        }
    ];

    // File upload functionality
    const maxFiles = 5;
    let fileCount = 0;
    const selectedFiles = [];
    const fileContainer = document.getElementById('fileContainer');
    const selectedFilesContainer = document.getElementById('selectedFiles');
    const addAttachmentBtn = document.getElementById('addAttachmentBtn');
    const attachmentCount = document.querySelector('.attachment-count');

    // Function to update file count display
    function updateFileCount() {
        attachmentCount.textContent = `(${fileCount}/${maxFiles})`;
        addAttachmentBtn.disabled = fileCount >= maxFiles;
        addAttachmentBtn.style.opacity = fileCount >= maxFiles ? '0.5' : '1';
        addAttachmentBtn.style.cursor = fileCount >= maxFiles ? 'not-allowed' : 'pointer';
    }

    // Function to create file input
    function createFileInput() {
        if (fileCount >= maxFiles) {
            alert(`Maximum ${maxFiles} files allowed`);
            return;
        }

        const fileId = `file-${Date.now()}`;
        const wrapper = document.createElement('div');
        wrapper.className = 'file-input-wrapper';
        wrapper.id = `wrapper-${fileId}`;
        
        wrapper.innerHTML = `
            <input type="file" id="${fileId}" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="file-input">
            <label for="${fileId}" class="file-input-label">Choose File</label>
            <span class="file-name">No file chosen</span>
            <button type="button" class="remove-file" onclick="removeFileInput('${fileId}')">
                <i class="bi bi-x"></i>
            </button>
        `;
        
        fileContainer.appendChild(wrapper);
        fileCount++;
        updateFileCount();
        
        // Add event listener to the new file input
        const fileInput = document.getElementById(fileId);
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                const fileName = file.name;
                const fileSize = formatFileSize(file.size);
                
                // Update the display
                this.nextElementSibling.nextElementSibling.textContent = fileName;
                
                // Add to selected files array
                selectedFiles.push({
                    id: fileId,
                    name: fileName,
                    size: file.size,
                    file: file
                });
                
                // Display in selected files section
                displaySelectedFiles();
                
                // Disable the input wrapper
                this.disabled = true;
                this.parentElement.style.opacity = '0.7';
            }
        });
    }

    // Function to remove file input
    function removeFileInput(fileId) {
        const wrapper = document.getElementById(`wrapper-${fileId}`);
        if (wrapper) {
            wrapper.remove();
            fileCount--;
            
            // Remove from selected files array
            const index = selectedFiles.findIndex(file => file.id === fileId);
            if (index > -1) {
                selectedFiles.splice(index, 1);
            }
            
            updateFileCount();
            displaySelectedFiles();
        }
    }

    // Function to format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Function to display selected files
    function displaySelectedFiles() {
        selectedFilesContainer.innerHTML = '';
        
        if (selectedFiles.length === 0) {
            return;
        }
        
        selectedFiles.forEach(file => {
            const fileItem = document.createElement('div');
            fileItem.className = 'selected-file-item';
            fileItem.innerHTML = `
                <div>
                    <span class="selected-file-name">${file.name}</span>
                    <span class="selected-file-size">${formatFileSize(file.size)}</span>
                </div>
                <button type="button" class="remove-file" onclick="removeSelectedFile('${file.id}')">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            selectedFilesContainer.appendChild(fileItem);
        });
    }

    // Function to remove selected file
    function removeSelectedFile(fileId) {
        // Remove from selected files array
        const index = selectedFiles.findIndex(file => file.id === fileId);
        if (index > -1) {
            selectedFiles.splice(index, 1);
        }
        
        // Remove the file input wrapper
        const wrapper = document.getElementById(`wrapper-${fileId}`);
        if (wrapper) {
            wrapper.remove();
            fileCount--;
        }
        
        updateFileCount();
        displaySelectedFiles();
    }

    // Add attachment button click event
    addAttachmentBtn.addEventListener('click', createFileInput);

    // Edit button functionality
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const ticketId = this.getAttribute('data-ticket-id');
            const ticket = tickets.find(t => t.id == ticketId);
            
            if (ticket) {
                document.getElementById('subject').value = ticket.subject;
                document.getElementById('priority').value = ticket.priority;
                document.getElementById('message').value = `Editing ticket #${ticketId}: ${ticket.subject}`;
                document.getElementById('ticketModalLabel').textContent = 'Edit Ticket';
                document.getElementById('submitTicket').textContent = 'Update Ticket';
            }
        });
    });

    // Delete button functionality
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const ticketId = this.getAttribute('data-ticket-id');
            if (confirm('Are you sure you want to delete this ticket?')) {
                const row = this.closest('.table-row, .support-ticket-card');
                row.style.opacity = '0.5';
                setTimeout(() => {
                    row.style.display = 'none';
                    alert(`Ticket #${ticketId} has been deleted`);
                }, 300);
            }
        });
    });

    // Form submission
    document.getElementById('submitTicket').addEventListener('click', function() {
        const subject = document.getElementById('subject').value;
        const priority = document.getElementById('priority').value;
        const message = document.getElementById('message').value;
        const isEdit = this.textContent === 'Update Ticket';
        
        if (!subject.trim() || !message.trim()) {
            alert('Please fill in all required fields');
            return;
        }
        
        // Check file sizes
        let totalSize = 0;
        let hasInvalidSize = false;
        
        selectedFiles.forEach(file => {
            totalSize += file.size;
            if (file.size > 12288 * 1024 * 1024) { // 12288MB in bytes
                hasInvalidSize = true;
                alert(`File "${file.name}" exceeds maximum size of 12288MB`);
            }
        });
        
        if (hasInvalidSize) {
            return;
        }
        
        if (isEdit) {
            alert(`Ticket updated successfully!\n\nSubject: ${subject}\nPriority: ${priority}\nMessage: ${message.substring(0, 100)}...\n\nFiles attached: ${selectedFiles.length}`);
        } else {
            alert(`New ticket created successfully!\n\nSubject: ${subject}\nPriority: ${priority}\nMessage: ${message.substring(0, 100)}...\n\nFiles attached: ${selectedFiles.length}`);
        }
        
        // Close modal
        ticketModal.hide();
        
        // Reset form and files
        resetForm();
    });

    // Function to reset form
    function resetForm() {
        document.getElementById('ticketForm').reset();
        document.getElementById('ticketModalLabel').textContent = 'Open Ticket';
        document.getElementById('submitTicket').textContent = 'Submit';
        
        // Clear file inputs
        fileContainer.innerHTML = '';
        selectedFilesContainer.innerHTML = '';
        selectedFiles.length = 0;
        fileCount = 0;
        updateFileCount();
    }

    // Reset modal when closed
    document.getElementById('ticketModal').addEventListener('hidden.bs.modal', resetForm);

    // Initialize file count
    updateFileCount();
</script>

@endsection