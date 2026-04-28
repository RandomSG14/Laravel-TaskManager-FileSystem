<meta name="csrf-token" content="{{ csrf_token() }}">
@extends('layouts.app')

@section('title', 'My Files')

@section('page-title', 'My Files')

<style>
     /* ─── Gradient Page Header ─────────────────────────────────── */
    .content-header {
        background: linear-gradient(135deg, #073bc986 0%, #10b3ff 100%);
        border-radius: 10px;
        padding: 14px 20px;
        color: white;
        margin-bottom: 12px;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--primary-500);
        box-shadow: 0 2px 8px rgba(240, 240, 240, 0.3);
    }

    .content-header::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 90px; height: 90px;
        background: rgba(255,255,255,.08);
        border-radius: 50%;
        transform: translate(22px,-22px);
    }

    .content-title {
        color: white;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 2px;
        position: relative;
        z-index: 1;
    }

    .content-subtitle {
        color: rgba(255,255,255,.8);
        font-size: 12px;
        margin: 0;
        font-weight: 400;
        position: relative;
        z-index: 1;
    }

    .cu-new-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: white;
        color: #1e004e;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all .15s;
        position: relative;
        z-index: 1;
    }

    .cu-new-btn:hover { background: #f5f3ff; color: #5b21b6; }
</style>

@section('content')
    <div class="main-content">
        <!-- Welcome Section -->
    
    <div class="content-header">
        <div class="d-flex justify-content-between align-items-center" style="position:relative;z-index:1;">
            <div>
                <h1 class="content-title">My Files</h1>
                <p class="content-subtitle">Manage and track your project progress</p>
            </div>
        </div>
    </div>
    
        <div class="row mb-6">    
    
    <div class="container-fluid mb-4">
    <!-- Main toolbar row -->
    <div class="row align-items-center g-2">
        <!-- Left side - Create button and Search bar -->
        <div class="col-md-6 col-lg-5">
            <div class="d-flex align-items-center gap-2">


                <!-- Create New Dropdown Button -->
                <div class="dropdown d-inline-block">
                    <button class="btn btn-light btn-sm dropdown-toggle"
                            type="button"
                            id="createNewDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        Create New
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="createNewDropdown">
                        <li>
                            <a class="dropdown-item" href="#" onclick="showCreateFolderModal()">
                                New Folder
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="showFileUpload()">
                                Upload File
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="showFolderUpload()">
                                Upload Folder
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Search Bar -->
                <input type="text"
                       class="form-control form-control-sm"
                       wire:model.live="search"
                       autocomplete="off"
                       wire:keydown.enter.prevent="onSearch"
                       placeholder="Search for files and folders"
                       style="min-width: 250px;" />
            </div>
        </div>
        
        <!-- Empty space - Middle (pushes buttons to the right) -->
        <div class="col-md-6 col-lg-7">
            <div class="d-flex justify-content-end align-items-center gap-2">
                <!-- Only Favourites Checkbox -->
                <div class="form-check me-2">
                    <input type="checkbox" 
                           class="form-check-input" 
                           id="onlyFavouritesCheckbox">
                    <label class="form-check-label" for="onlyFavouritesCheckbox">
                        Only Favourites
                    </label>
                </div>
                
                <!-- Share Button -->
                <button type="button"
                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center"
                        onclick="onClick()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16" class="me-1">
                        <path fill-rule="evenodd"
                              d="M15.75 4.5a3 3 0 11.825 2.066l-8.421 4.679a3.002 3.002 0 010 1.51l8.421 4.679a3 3 0 11-.729 1.31l-8.421-4.678a3 3 0 110-4.132l8.421-4.679a3 3 0 01-.096-.755z"
                              clip-rule="evenodd"/>
                    </svg>
                    Share
                </button>
                
                <!-- Download Button -->
                <button type="button" 
                        class="btn btn-primary btn-sm d-inline-flex align-items-center"
                        onclick="downloadFiles()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                         width="16" height="16" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Download
                </button>
                
                <!-- Delete Button -->
                <button type="button" 
                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center"
                        onclick="onDeleteClick()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                         width="16" height="16" class="me-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Folder Modal -->
<div class="modal fade" id="createFolderModal" tabindex="-1" aria-labelledby="createFolderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createFolderModalLabel">Create New Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createFolderForm">
                    <div class="mb-3">
                        <label for="folderName" class="form-label">Folder Name</label>
                        <input type="text" 
                               class="form-control" 
                               id="folderName" 
                               placeholder="Enter folder name"
                               required
                               :value="csrf_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createFolder()">Create</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete selected files?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="onDeleteCancel()">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="onDeleteConfirm()">Delete</button>
            </div>
        </div>
    </div>
</div>


   
    
    <div class="flex-grow-1 overflow-auto">
                    <form id="bulkForm" method="POST">
                    @csrf
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th width="40"></th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Size</th>
                                <th>Owner</th>
                                <th>Last Modified</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($files as $file)
                            <tr class="file-row" data-id="{{ $file->id }}" data-type="{{ $file->is_folder ? 'folder' : 'file' }}">
                                <!-- Checkbox -->
                                <td>
                                    <input type="checkbox" 
                                           name="selected_ids[]" 
                                           value="{{ $file->id }}" 
                                           class="form-check-input file-checkbox">
                                </td>
                                
                                <!-- Favourite Star -->
                                <td>
                                    <a href="javascript:void(0)" 
                                       onclick="toggleFavourite({{ $file->id }})" 
                                       class="text-warning">
                                        <i class="fas fa-star{{ $file->is_favourite ? '' : '-o' }}"></i>
                                    </a>
                                </td>
                                
                                <!-- Name with Icon -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($file->is_folder)
                                            <i class="fas fa-folder text-warning fa-lg"></i>
                                            <a href="{{ route('files.index', ['parent_id' => $file->id]) }}" 
                                               class="text-decoration-none fw-semibold">
                                                {{ $file->name }}
                                            </a>
                                        @else
                                            @php
                                                $extension = pathinfo($file->name, PATHINFO_EXTENSION);
                                                $iconClass = 'fa-file';
                                                $iconColor = 'text-secondary';
                                                
                                                if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                                    $iconClass = 'fa-file-image';
                                                    $iconColor = 'text-primary';
                                                } elseif($extension == 'pdf') {
                                                    $iconClass = 'fa-file-pdf';
                                                    $iconColor = 'text-danger';
                                                } elseif(in_array($extension, ['doc', 'docx'])) {
                                                    $iconClass = 'fa-file-word';
                                                    $iconColor = 'text-primary';
                                                } elseif(in_array($extension, ['xls', 'xlsx'])) {
                                                    $iconClass = 'fa-file-excel';
                                                    $iconColor = 'text-success';
                                                } elseif(in_array($extension, ['zip', 'rar', '7z'])) {
                                                    $iconClass = 'fa-file-archive';
                                                    $iconColor = 'text-warning';
                                                } elseif(in_array($extension, ['mp3', 'wav', 'ogg'])) {
                                                    $iconClass = 'fa-file-audio';
                                                    $iconColor = 'text-info';
                                                } elseif(in_array($extension, ['mp4', 'avi', 'mkv'])) {
                                                    $iconClass = 'fa-file-video';
                                                    $iconColor = 'text-info';
                                                } elseif(in_array($extension, ['txt', 'md'])) {
                                                    $iconClass = 'fa-file-alt';
                                                    $iconColor = 'text-secondary';
                                                }
                                            @endphp
                                            <i class="fas {{ $iconClass }} {{ $iconColor }} fa-lg"></i>
                                            <span class="fw-semibold">{{ $file->name }}</span>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Type -->
                                <td>
                                    @if($file->is_folder)
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="fas fa-folder"></i> Folder
                                        </span>
                                    @else
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            <i class="fas fa-file"></i> {{ strtoupper($extension) ?: 'File' }}
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Size -->
                                <td>
                                    @if(!$file->is_folder && $file->size)
                                        {{ number_format($file->size / 1024, 2) }} KB
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                
                                <!-- Owner -->
                                <td>
                                    {{ $file->creator->name ?? 'Unknown' }}
                                </td>
                                
                                <!-- Last Modified -->
                                <td title="{{ $file->updated_at }}">
                                    {{ $file->updated_at ? $file->updated_at->diffForHumans() : 'N/A' }}
                                </td>
                                
                                <!-- Actions -->
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if(!$file->is_folder)
                                            <a href="{{ route('files.download', $file->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <a href="{{ route('files.preview', $file->id) }}" 
                                               class="btn btn-outline-secondary" 
                                               title="Preview" 
                                               target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('files.index', ['parent_id' => $file->id]) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Open">
                                                <i class="fas fa-folder-open"></i>
                                            </a>
                                        @endif
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="deleteItem({{ $file->id }}, '{{ addslashes($file->name) }}')"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No files or folders found</h5>
                                    <p class="text-muted">Create a new folder or upload a file to get started</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>




    
    <div id="loadMoreIntersect"></div>
</div>


@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/dashboard/style.css') }}">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>



    let token = document.head.querySelector('meta[name="csrf-token"]');
 

    /////// Create new dropdown

    // Initialize dropdown and modals when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Bootstrap dropdown
        const dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        dropdownElementList.map(function(dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
        
        // Initialize modals
        const modalElement = document.getElementById('createFolderModal');
        if (modalElement) {
            window.createFolderModalInstance = new bootstrap.Modal(modalElement);
        }
    });


    // Show Create Folder Modal
    function showCreateFolderModal() {
        if (window.createFolderModalInstance) {
            // Clear input field
            const folderNameInput = document.getElementById('folderName');
            if (folderNameInput) {
                folderNameInput.value = '';
            }
            window.createFolderModalInstance.show();
        } else {
            console.error('Modal instance not found');
        }
    }

    // Create Folder function
    function createFolder() {
        const folderName = document.getElementById('folderName').value;
        
        if (!folderName || folderName.trim() === '') {
            showErrorNotification('Please enter a folder name');
            return;
        }

        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Make AJAX request to create folder
        fetch('{{ route("folder.create") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                name: folderName,
                parent_id: null
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessNotification('Folder created successfully');
                window.createFolderModalInstance.hide();
                // Refresh the page or reload file list
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showErrorNotification(data.message || 'Failed to create folder');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorNotification('An error occurred while creating the folder');
        });
    }


    // Notification functions (using Bootstrap)
    function showErrorNotification(message) {
        // Create Bootstrap alert if it doesn't exist
        let alertDiv = document.getElementById('downloadErrorAlert');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.id = 'downloadErrorAlert';
            alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alertDiv.style.zIndex = '9999';
            alertDiv.style.minWidth = '300px';
            alertDiv.innerHTML = `
                <span id="errorMessage"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.body.appendChild(alertDiv);
        }
        
        const messageSpan = alertDiv.querySelector('#errorMessage');
        if (messageSpan) messageSpan.textContent = message;
        
        alertDiv.classList.remove('d-none');
        alertDiv.style.display = 'block';
        
        // Auto-hide after 3 seconds
        setTimeout(() => {
            alertDiv.classList.add('fade');
            setTimeout(() => {
                alertDiv.style.display = 'none';
                alertDiv.classList.remove('fade');
            }, 500);
        }, 3000);
    }


    function showSuccessNotification(message) {
        let successToast = document.getElementById('createSuccessToast');
        if (!successToast) {
            successToast = document.createElement('div');
            successToast.id = 'createSuccessToast';
            successToast.className = 'toast position-fixed bottom-0 end-0 m-3';
            successToast.setAttribute('role', 'alert');
            successToast.setAttribute('aria-live', 'assertive');
            successToast.setAttribute('aria-atomic', 'true');
            successToast.innerHTML = `
                <div class="toast-header bg-success text-white">
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body" id="successMessageText"></div>
            `;
            document.body.appendChild(successToast);
        }
        
        const messageSpan = successToast.querySelector('#successMessageText');
        if (messageSpan) messageSpan.textContent = message;
        
        const toast = new bootstrap.Toast(successToast, {
            autohide: true,
            delay: 3000
        });
        toast.show();
    }
    
    // Expose functions globally
    window.showCreateFolderModal = showCreateFolderModal;
    window.createFolder = createFolder;


    

</script>

@endpush
