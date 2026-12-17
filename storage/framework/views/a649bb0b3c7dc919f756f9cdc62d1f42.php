<?php $__env->startSection('title', 'Kullanıcı Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-4">Kullanıcı Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold" id="userFormTitle">Yeni Kullanıcı Ekle</h5>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('admin.users.create')); ?>" method="POST" id="userForm">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Ad Soyad</label>
                                    <input type="text" name="user_name" value="<?php echo e(old('user_name')); ?>" maxlength="70" id="user_name_input" class="form-control" placeholder="Örn: Ahmet Yılmaz" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">E-posta Adresi</label>
                                    <input type="email" name="user_email" value="<?php echo e(old('user_email')); ?>" maxlength="100" id="user_mail_input" class="form-control" placeholder="ahmet@example.com" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-secondary small fw-bold">Yetki Rolü / Grubu</label>
                                    <select name="role_id" id="role_id_select" value="<?php echo e(old('role_id')); ?>" class="form-select" required>
                                        <option value="">Rol Seçiniz...</option>
                                        <?php if(isset($groups)): ?>
                                            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($group->group_secret_id); ?>"><?php echo e($group->group_name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <div class="mb-3" id="passwordGroup">
                                    <label class="form-label text-secondary small fw-bold">Parola</label>
                                    <input type="password" name="password" maxlength="24" id="password_input" class="form-control" placeholder="******">
                                    <small class="text-muted d-block mt-1 fs-7" id="passHelpText">Düzenleme yaparken boş bırakırsanız şifre değişmez.</small>
                                </div>

                                <div class="d-flex justify-content-between pt-2">
                                    <button type="button" class="btn btn-light btn-sm d-none" id="cancelUserEditBtn" onclick="resetUserForm()">İptal</button>
                                    <button type="submit" class="btn btn-primary btn-sm ms-auto" id="userSubmitBtn">Kullanıcıyı Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0">
                        <form action="<?php echo e(route('admin.users.bulkDelete')); ?>" method="POST" id="bulkUserDeleteForm" onsubmit="return confirm('Seçilen kullanıcıları silmek istediğinize emin misiniz?');">
                            <?php echo csrf_field(); ?>
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 fs-6 fw-bold">Kullanıcı Listesi</h5>
                                <button type="submit" class="btn btn-sm btn-outline-danger d-none" id="btnBulkDeleteUsers">
                                    Seçilenleri Sil (<span id="selectedUserCount">0</span>)
                                </button>
                            </div>

                            <div class="p-3 border-bottom bg-light">
                                <input type="text" id="userSearch" class="form-control form-control-sm" placeholder="İsim veya e-posta adresi ile anlık ara...">
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0" id="userTable">
                                        <thead class="table-light">
                                        <tr>
                                            <th class="ps-3" style="width: 40px;">
                                                <input type="checkbox" class="form-check-input" id="checkAllUsers">
                                            </th>
                                            <th>İsim - Soyisim</th>
                                            <th>E-posta</th>
                                            <th>Yetki Rolü</th>
                                            <th class="text-end pe-3">İşlemler</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr class="user-row">
                                                <td class="ps-3">
                                                    <input type="checkbox" name="user_secret_ids[]" value="<?php echo e($user->user_secret_id); ?>" class="form-check-input user-select-check">
                                                </td>
                                                <td class="fw-bold user-name-cell"><?php echo e($user->user_name); ?></td>
                                                <td class="user-email-cell"><?php echo e($user->user_mail); ?></td>
                                                <td>
                                                    <span class="badge bg-light text-dark border-0 fw-normal px-2 py-1">
                                                        <?php echo e($user->rolegr->group_name ?? 'Rol Atanmadı'); ?>

                                                    </span>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-secondary me-1"
                                                            onclick="editUser('<?php echo e($user->user_secret_id); ?>', '<?php echo e($user->user_name); ?>', '<?php echo e($user->user_mail); ?>', '<?php echo e($user->role_id); ?>', '<?php echo e(route('admin.users.edit', $user->user_secret_id)); ?>')">
                                                        Düzenle
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger"
                                                            onclick="deleteSingleUser('<?php echo e(route('admin.users.delete', $user->user_secret_id)); ?>')">
                                                        Sil
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">Kayıtlı kullanıcı bulunamadı.</td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <form id="singleUserDeleteForm" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const userSearch = document.getElementById('userSearch');
            if(userSearch) {
                userSearch.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    document.querySelectorAll('#userTable .user-row').forEach(row => {
                        const name = row.querySelector('.user-name-cell').textContent.toLowerCase();
                        const email = row.querySelector('.user-email-cell').textContent.toLowerCase();
                        row.style.display = (name.includes(filter) || email.includes(filter)) ? '' : 'none';
                    });
                });
            }

            const checkAllUsers = document.getElementById('checkAllUsers');
            const userChecks = document.querySelectorAll('.user-select-check');
            const btnBulkDeleteUsers = document.getElementById('btnBulkDeleteUsers');
            const selectedUserCount = document.getElementById('selectedUserCount');

            function updateUserBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.user-select-check:checked').length;
                selectedUserCount.innerText = checkedCount;
                if (checkedCount > 0) {
                    btnBulkDeleteUsers.classList.remove('d-none');
                } else {
                    btnBulkDeleteUsers.classList.add('d-none');
                }
            }

            if(checkAllUsers) {
                checkAllUsers.addEventListener('change', function() {
                    userChecks.forEach(cb => cb.checked = this.checked);
                    updateUserBulkDeleteState();
                });
            }

            userChecks.forEach(cb => {
                cb.addEventListener('change', function() {
                    if(!this.checked && checkAllUsers) checkAllUsers.checked = false;
                    updateUserBulkDeleteState();
                });
            });
        });

        function deleteSingleUser(url) {
            if(confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')) {
                const form = document.getElementById('singleUserDeleteForm');
                form.action = url;
                form.submit();
            }
        }

        function editUser(secretId, name, mail, roleId, updateUrl) {
            document.getElementById('userFormTitle').innerText = 'Kullanıcıyı Düzenle';
            document.getElementById('user_name_input').value = name;
            document.getElementById('user_mail_input').value = mail;
            document.getElementById('role_id_select').value = roleId;

            const form = document.getElementById('userForm');
            if(updateUrl) form.action = updateUrl;

            document.getElementById('userSubmitBtn').innerText = 'Güncelle';
            document.getElementById('cancelUserEditBtn').classList.remove('d-none');
        }

        function resetUserForm() {
            document.getElementById('userFormTitle').innerText = 'Yeni Kullanıcı Ekle';
            document.getElementById('user_name_input').value = '';
            document.getElementById('user_mail_input').value = '';
            document.getElementById('role_id_select').value = '';

            const form = document.getElementById('userForm');
            form.action = "<?php echo e(route('admin.users.create')); ?>";

            document.getElementById('userSubmitBtn').innerText = 'Kullanıcıyı Kaydet';
            document.getElementById('cancelUserEditBtn').classList.add('d-none');
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/romateknoloji/Herd/e-commerce/resources/views/adminlte/pages/users.blade.php ENDPATH**/ ?>