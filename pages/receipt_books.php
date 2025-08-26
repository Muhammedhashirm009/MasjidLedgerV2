<?php
$receiptBooks = getReceiptBooksData();
?>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book me-2"></i>Add Receipt Book
                </h5>
            </div>
            <div class="card-body">
                <form id="receiptBookForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Book Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="start_number" class="form-label">Starting Receipt Number *</label>
                        <input type="number" class="form-control" id="start_number" name="start_number" 
                               min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_number" class="form-label">Ending Receipt Number *</label>
                        <input type="number" class="form-control" id="end_number" name="end_number" 
                               min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i>Add Receipt Book
                    </button>
                </form>
                
                <div id="receiptBookMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Receipt Books</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="refreshReceiptBooks()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Book Name</th>
                                <th>Range</th>
                                <th>Used</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="receiptBooksList">
                            <?php
                            if(empty($receiptBooks)) {
                                echo '<tr><td colspan="5" class="text-center text-muted">No receipt books yet</td></tr>';
                            } else {
                                // Get used receipt numbers for each book
                                $receiptIncome = getReceiptIncomeData();
                                $usedReceipts = [];
                                
                                foreach($receiptIncome as $income) {
                                    $bookId = $income['receipt_book_id'];
                                    if(!isset($usedReceipts[$bookId])) {
                                        $usedReceipts[$bookId] = [];
                                    }
                                    $usedReceipts[$bookId][] = $income['receipt_number'];
                                }
                                
                                foreach($receiptBooks as $book) {
                                    $totalReceipts = $book['end_number'] - $book['start_number'] + 1;
                                    $usedCount = isset($usedReceipts[$book['id']]) ? count($usedReceipts[$book['id']]) : 0;
                                    $remainingCount = $totalReceipts - $usedCount;
                                    
                                    $status = 'Active';
                                    $statusClass = 'success';
                                    if($remainingCount <= 0) {
                                        $status = 'Full';
                                        $statusClass = 'danger';
                                    } elseif($remainingCount <= 10) {
                                        $status = 'Low';
                                        $statusClass = 'warning';
                                    }
                                    
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($book['name']) . '</td>';
                                    echo '<td>' . $book['start_number'] . ' - ' . $book['end_number'] . '</td>';
                                    echo '<td>' . $usedCount . ' / ' . $totalReceipts . '</td>';
                                    echo '<td><span class="badge bg-' . $statusClass . '">' . $status . '</span></td>';
                                    echo '<td>';
                                    echo '<button class="btn btn-sm btn-outline-info me-1" onclick="viewBookDetails(\'' . $book['id'] . '\')" title="View Details"><i class="fas fa-eye"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-primary me-1" onclick="editReceiptBook(\'' . $book['id'] . '\')" title="Edit"><i class="fas fa-edit"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-danger" onclick="deleteReceiptBook(\'' . $book['id'] . '\')" title="Delete"><i class="fas fa-trash"></i></button>';
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Receipt Book Modal -->
<div class="modal fade" id="editReceiptBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Receipt Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editReceiptBookForm">
                    <input type="hidden" id="edit_book_id" name="book_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Book Name *</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_start_number" class="form-label">Starting Receipt Number *</label>
                        <input type="number" class="form-control" id="edit_start_number" name="start_number" 
                               min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_end_number" class="form-label">Ending Receipt Number *</label>
                        <input type="number" class="form-control" id="edit_end_number" name="end_number" 
                               min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateReceiptBook()">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Book Details Modal -->
<div class="modal fade" id="bookDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Receipt Book Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="bookDetailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('receiptBookForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('receiptBookMessage');
    
    // Show loading
    messageDiv.innerHTML = '<div class="alert alert-info">Processing...</div>';
    
    fetch('ajax/process_receipt_book.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            this.reset();
            refreshReceiptBooks();
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        messageDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
    });
});

function refreshReceiptBooks() {
    fetch('ajax/process_receipt_book.php?action=list')
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateReceiptBooksList(data.data);
        }
    });
}

function updateReceiptBooksList(booksData) {
    const tbody = document.getElementById('receiptBooksList');
    
    if(booksData.books.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No receipt books yet</td></tr>';
        return;
    }
    
    let html = '';
    booksData.books.forEach(book => {
        const totalReceipts = book.end_number - book.start_number + 1;
        const usedCount = booksData.usage[book.id] || 0;
        const remainingCount = totalReceipts - usedCount;
        
        let status = 'Active';
        let statusClass = 'success';
        if(remainingCount <= 0) {
            status = 'Full';
            statusClass = 'danger';
        } else if(remainingCount <= 10) {
            status = 'Low';
            statusClass = 'warning';
        }
        
        html += `<tr>
            <td>${book.name}</td>
            <td>${book.start_number} - ${book.end_number}</td>
            <td>${usedCount} / ${totalReceipts}</td>
            <td><span class="badge bg-${statusClass}">${status}</span></td>
            <td>
                <button class="btn btn-sm btn-outline-info me-1" onclick="viewBookDetails('${book.id}')" title="View Details"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="editReceiptBook('${book.id}')" title="Edit"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteReceiptBook('${book.id}')" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    tbody.innerHTML = html;
}

function editReceiptBook(bookId) {
    fetch('ajax/process_receipt_book.php?action=get&id=' + bookId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const book = data.data;
            document.getElementById('edit_book_id').value = book.id;
            document.getElementById('edit_name').value = book.name;
            document.getElementById('edit_start_number').value = book.start_number;
            document.getElementById('edit_end_number').value = book.end_number;
            document.getElementById('edit_description').value = book.description || '';
            
            new bootstrap.Modal(document.getElementById('editReceiptBookModal')).show();
        }
    });
}

function updateReceiptBook() {
    const formData = new FormData(document.getElementById('editReceiptBookForm'));
    formData.append('action', 'update');
    
    fetch('ajax/process_receipt_book.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            bootstrap.Modal.getInstance(document.getElementById('editReceiptBookModal')).hide();
            refreshReceiptBooks();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

function viewBookDetails(bookId) {
    fetch('ajax/process_receipt_book.php?action=details&id=' + bookId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const book = data.data.book;
            const receipts = data.data.receipts;
            const totalReceipts = book.end_number - book.start_number + 1;
            const usedCount = receipts.length;
            
            let content = `
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Book Name:</strong></div>
                    <div class="col-sm-9">${book.name}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Range:</strong></div>
                    <div class="col-sm-9">${book.start_number} - ${book.end_number} (${totalReceipts} receipts)</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Used:</strong></div>
                    <div class="col-sm-9">${usedCount} receipts</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Remaining:</strong></div>
                    <div class="col-sm-9">${totalReceipts - usedCount} receipts</div>
                </div>
                ${book.description ? `
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Description:</strong></div>
                    <div class="col-sm-9">${book.description}</div>
                </div>
                ` : ''}
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Created:</strong></div>
                    <div class="col-sm-9">${new Date(book.created_at).toLocaleString('en-US')}</div>
                </div>
            `;
            
            if(receipts.length > 0) {
                content += `
                    <hr>
                    <h6>Recent Receipts from this Book:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                receipts.slice(0, 10).forEach(receipt => {
                    content += `
                        <tr>
                            <td>#${receipt.receipt_number}</td>
                            <td>${new Date(receipt.date).toLocaleDateString('en-US')}</td>
                            <td>${receipt.category}</td>
                            <td>₹${parseFloat(receipt.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                        </tr>
                    `;
                });
                
                content += `
                            </tbody>
                        </table>
                    </div>
                `;
            }
            
            document.getElementById('bookDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('bookDetailsModal')).show();
        }
    });
}

function deleteReceiptBook(bookId) {
    if(!confirm('Are you sure you want to delete this receipt book? This action cannot be undone.')) {
        return;
    }
    
    fetch('ajax/process_receipt_book.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=delete&id=' + bookId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            refreshReceiptBooks();
        } else {
            alert('Error: ' + data.message);
        }
    });
}
</script>
