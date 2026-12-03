<?php
ob_start();
$isEditing = isset($customer);
$customer = $customer ?? [];
$customers = $customers ?? [];
$escape = static fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-person-plus text-primary me-2"></i><?= $isEditing ? 'Edit Customer' : 'Customer Form' ?></h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>
            <div class="col-auto"><span class="badge bg-primary">* Required fields</span></div>
        </div>
        <hr>
        <form action="<?= BASE_URL ?>index.php?url=customercontroller/<?= $isEditing ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if ($isEditing): ?>
                <input type="hidden" name="original_customer_num" value="<?= $escape($customer['fld_customer_num'] ?? '') ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="customer_num" class="form-label">Customer ID <span class="text-danger">*</span></label>
                    <input type="text" name="customer_num" id="customer_num" class="form-control" placeholder="Enter Customer ID" value="<?= $isEditing ? $escape($customer['fld_customer_num'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="customer_name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Enter Customer Name" value="<?= $isEditing ? $escape($customer['fld_customer_name'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="customer_gender" class="form-label">Gender <span class="text-danger">*</span></label>
                    <?php $gender = $customer['fld_customer_gender'] ?? ''; ?>
                    <select name="customer_gender" id="customer_gender" class="form-select" required>
                        <option value="" <?= $gender === '' ? 'selected' : '' ?>>Select Gender</option>
                        <?php foreach (['Male', 'Female'] as $option): ?>
                            <option value="<?= $escape($option) ?>" <?= $gender === $option ? 'selected' : '' ?>><?= $escape($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="customer_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="customer_phone" id="customer_phone" class="form-control" placeholder="Enter Phone Number" value="<?= $isEditing ? $escape($customer['fld_customer_phone'] ?? '') : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="register_date" class="form-label">Register Date <span class="text-danger">*</span></label>
                    <input type="date" name="register_date" id="register_date" class="form-control" value="<?= $isEditing ? $escape($customer['fld_customer_register_date'] ?? '') : '' ?>" required>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <button type="submit" name="<?= $isEditing ? 'update' : 'create' ?>" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= $isEditing ? 'Update' : 'Create' ?></button>
            <button type="reset" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i>Clear</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col"><h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Customer List</h5><small class="text-muted">View and manage all customers</small></div>
            <div class="col-auto"><span class="badge bg-success">Total: <?= count($customers) ?> items</span></div>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark"><tr><th>Customer ID</th><th>Name</th><th>Gender</th><th>Phone</th><th>Register Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($customers): foreach ($customers as $row): ?>
                        <tr>
                            <td><?= $escape($row['fld_customer_num'] ?? '') ?></td>
                            <td><?= $escape($row['fld_customer_name'] ?? '') ?></td>
                            <td><?= $escape($row['fld_customer_gender'] ?? '') ?></td>
                            <td><?= $escape($row['fld_customer_phone'] ?? '') ?></td>
                            <td><?= $escape($row['fld_customer_register_date'] ?? '') ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>index.php?url=customercontroller/edit/<?= rawurlencode((string)$row['fld_customer_num']) ?>" class="btn btn-sm btn-warning" aria-label="Edit customer"><i class="bi bi-pencil"></i></a>
                                <a href="<?= BASE_URL ?>index.php?url=customercontroller/delete/<?= rawurlencode((string)$row['fld_customer_num']) ?>" class="btn btn-sm btn-danger" aria-label="Delete customer" onclick="return confirm('Delete this customer?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center">No customers found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
