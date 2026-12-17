@extends('adminlte.layouts.app')

@section('title', 'Yetki ve Grup Yönetimi')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-4">Yetki ve Grup Yönetimi</h1>
        </div>
    </div>

    <div class="app-content mt-3">
        <div class="container-fluid">

            <ul class="nav nav-tabs mb-3" id="permTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="groups-tab" data-bs-toggle="tab" data-bs-target="#groups-content"
                        type="button" role="tab">
                        1. Gruplar
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="permissions-tab" data-bs-toggle="tab" data-bs-target="#permissions-content"
                        type="button" role="tab">
                        2. Yetki Tanımları
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-primary" id="bulk-groups-tab" data-bs-toggle="tab"
                        data-bs-target="#bulk-groups-content" type="button" role="tab">
                        3. Çoklu Yetki Bağlama
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="permTabsContent">

                <div class="tab-pane fade show active" id="groups-content" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white py-3">
                                    <h5 class="card-title mb-0 fs-6 fw-bold" id="groupFormTitle">Yeni Grup Ekle</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.groups.adding') }}" method="POST" id="groupForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Grup Adı</label>
                                            <input type="text"  value="{{ old('group_name') }}" name="group_name" maxlength="50" id="group_name_input"
                                                class="form-control" placeholder="Örn: Editörler" required>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-light btn-sm d-none"
                                                id="cancelGroupEditBtn" onclick="resetGroupForm()">İptal</button>
                                            <button type="submit" class="btn btn-primary btn-sm ms-auto"
                                                id="groupSubmitBtn">Kaydet</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 mb-4">
                            <div class="card shadow-sm border-0">
                                <form action="{{ route('admin.groups.bulkDelete') }}" method="POST"
                                    id="bulkGroupDeleteForm"
                                    onsubmit="return confirm('Seçilen grupları silmek istediğinize emin misiniz?');">
                                    @csrf
                                    <div
                                        class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0 fs-6 fw-bold">Mevcut Gruplar</h5>
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-none"
                                            id="btnBulkDeleteGroups">
                                            Seçilenleri Sil (<span id="selectedGroupCount">0</span>)
                                        </button>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3" style="width: 40px;">
                                                        <input type="checkbox" class="form-check-input" id="checkAllGroups">
                                                    </th>
                                                    <th>Grup Adı</th>
                                                    <th class="text-end pe-3">İşlemler</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @isset($groups)
                                                    @forelse($groups as $group)
                                                        <tr>
                                                            <td class="ps-3">
                                                                <input type="checkbox" name="group_secret_ids[]"
                                                                    value="{{ $group->group_secret_id }}"
                                                                    class="form-check-input group-select-check">
                                                            </td>
                                                            <td>{{ $group->group_name }}</td>
                                                            <td class="text-end pe-3">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-link text-decoration-none text-secondary me-1"
                                                                    onclick="editGroup('{{ $group->group_secret_id }}', '{{ $group->group_name }}', '{{ route('admin.groups.editing', $group->group_secret_id) }}')">
                                                                    Düzenle
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-link text-decoration-none text-danger"
                                                                    onclick="deleteSingleGroup('{{ route('admin.groups.delete', $group->group_secret_id) }}')">Sil</button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center py-3 text-muted">Henüz grup
                                                                eklenmemiş.</td>
                                                        </tr>
                                                    @endforelse
                                                @endisset
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="permissions-content" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white py-3">
                                    <h5 class="card-title mb-0 fs-6 fw-bold" id="permFormTitle">Yeni Yetki Ekle</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.perms.added') }}" method="POST" id="permForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label text-secondary small fw-bold">Yetki Kodu / Adı</label>
                                            <input type="text" value="{{ old('perm_name') }}" name="perm_name" maxlength="60" id="perm_name_input"
                                                class="form-control" placeholder="Örn: user.create" required>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-light btn-sm d-none"
                                                id="cancelPermEditBtn" onclick="resetPermForm()">İptal</button>
                                            <button type="submit" class="btn btn-success btn-sm ms-auto"
                                                id="permSubmitBtn">Kaydet</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 mb-4">
                            <div class="card shadow-sm border-0">
                                <form action="{{ route('admin.perms.bulkDelete') }}" method="POST"
                                    id="bulkPermDeleteForm"
                                    onsubmit="return confirm('Seçilen yetkileri silmek istediğinize emin misiniz?');">
                                    @csrf
                                    <div
                                        class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0 fs-6 fw-bold">Sistemdeki Tüm Yetkiler</h5>
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-none"
                                            id="btnBulkDeletePerms">
                                            Seçilenleri Sil (<span id="selectedPermCount">0</span>)
                                        </button>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3" style="width: 40px;">
                                                        <input type="checkbox" class="form-check-input"
                                                            id="checkAllPerms">
                                                    </th>
                                                    <th>Yetki Kodu</th>
                                                    <th class="text-end pe-3">İşlemler</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $permissionsList = $data ?? $permissions ?? null; @endphp
                                                @isset($permissionsList)
                                                    @forelse($permissionsList as $perm)
                                                        <tr>
                                                            <td class="ps-3">
                                                                <input type="checkbox" name="perm_secret_ids[]"
                                                                    value="{{ $perm->perm_secret_id }}"
                                                                    class="form-check-input perm-select-check">
                                                            </td>
                                                            <td><code>{{ $perm->perm_name }}</code></td>
                                                            <td class="text-end pe-3">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-link text-decoration-none text-secondary me-1"
                                                                    onclick="editPerm('{{ $perm->perm_secret_id }}', '{{ $perm->perm_name }}', '{{ route('admin.perms.edited', $perm->perm_secret_id) }}')">
                                                                    Düzenle
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-link text-decoration-none text-danger"
                                                                    onclick="deleteSinglePerm('{{ route('admin.perms.delete', $perm->perm_secret_id) }}')">Sil</button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center py-3 text-muted">Henüz yetki
                                                                tanımlanmamış.</td>
                                                        </tr>
                                                    @endforelse
                                                @endisset
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="bulk-groups-content" role="tabpanel">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fs-6 fw-bold">Gruba Yetki Tanımla</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.groups.assignBulkPermissions') }}" method="POST"
                                id="bulkGroupForm">
                                @csrf
                                <div class="row">

                                    <div class="col-md-4 mb-4 border-end">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label text-secondary small fw-bold mb-0">1. Gruplar</label>
                                            <div>
                                                <button type="button"
                                                    class="btn btn-xs btn-link text-decoration-none p-0 me-2"
                                                    id="selectAllGroups">Tümünü Seç</button>
                                                <button type="button"
                                                    class="btn btn-xs btn-link text-decoration-none text-muted p-0"
                                                    id="deselectAllGroups">Temizle</button>
                                            </div>
                                        </div>

                                        <input type="text" id="groupSearch" class="form-control form-control-sm mb-2"
                                            placeholder="Grup ara...">

                                        <div class="border rounded p-2" style="max-height: 350px; overflow-y: auto;"
                                            id="groupList">
                                            @isset($groups)
                                                @forelse($groups as $group)
                                                    <div class="form-check my-2 group-item">
                                                        <input class="form-check-input group-checkbox" type="checkbox"
                                                            name="group_ids[]" value="{{ $group->group_secret_id }}"
                                                            id="bg_group_{{ $group->group_secret_id }}">
                                                        <label class="form-check-label user-select-none w-100"
                                                            for="bg_group_{{ $group->group_secret_id }}">
                                                            {{ $group->group_name }}
                                                        </label>
                                                    </div>
                                                @empty
                                                    <p class="text-muted small text-center py-3">Kayıtlı grup yok.</p>
                                                @endforelse
                                            @endisset
                                        </div>
                                    </div>

                                    <div class="col-md-8 mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label text-secondary small fw-bold mb-0">2. Yetkiler</label>
                                            <div>
                                                <button type="button"
                                                    class="btn btn-xs btn-link text-decoration-none p-0 me-2"
                                                    id="selectAllPerms">Tümünü Seç</button>
                                                <button type="button"
                                                    class="btn btn-xs btn-link text-decoration-none text-muted p-0"
                                                    id="deselectAllPerms">Temizle</button>
                                            </div>
                                        </div>

                                        <input type="text" id="permSearch" class="form-control form-control-sm mb-2"
                                            placeholder="Yetki ara...">

                                        <div class="border rounded p-2" style="max-height: 350px; overflow-y: auto;"
                                            id="permList">
                                            @php
                                                $permissionsList = $data ?? ($permissions ?? []);
                                            @endphp

                                            @forelse($permissionsList as $perm)
                                                <div class="form-check my-2 perm-item">
                                                    <input class="form-check-input perm-checkbox" type="checkbox"
                                                        name="permission_ids[]" value="{{ $perm->perm_secret_id }}"
                                                        id="bg_perm_{{ $perm->perm_secret_id }}">
                                                    <label class="form-check-label user-select-none w-100"
                                                        for="bg_perm_{{ $perm->perm_secret_id }}">
                                                        <code>{{ $perm->perm_name }}</code>
                                                    </label>
                                                </div>
                                            @empty
                                                <div class="text-center py-4 text-muted">Sistemde yetki bulunamadı.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-4">
                                        Seçili Gruplara Yetkileri Bağla
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fs-6 fw-bold">Grup ve Yetki Dağılımı</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 250px;" class="ps-3">Grup Adı</th>
                                    <th>Tanımlı Yetkiler</th>
                                    <th class="text-center" style="width: 90px;">Adet</th>
                                    <th class="text-end pe-3" style="width: 150px;">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @isset($groups)
                                    @forelse($groups as $group)
                                        <tr>
                                            <td class="fw-bold ps-3 py-3">{{ $group->group_name }}</td>
                                            <td class="py-3">
                                                @if ($group->permissions && $group->permissions->count() > 0)
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach ($group->permissions as $perm)
                                                            <span
                                                                class="badge bg-light text-dark border-0 fw-normal py-1 px-2 d-inline-flex align-items-center gap-1">
                                                                <code>{{ $perm->perm_name }}</code>
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted small">Henüz yetki tanımlanmamış.</span>
                                                @endif
                                            </td>
                                            <td class="text-center py-3">
                                                <span class="badge bg-secondary rounded-pill">
                                                    {{ $group->permissions ? $group->permissions->count() : 0 }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-3 py-3">
                                                @if ($group->permissions && $group->permissions->count() > 0)
                                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#bulkModal_{{ $group->group_secret_id }}">
                                                        Toplu Yetki Sil
                                                    </button>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">Kayıtlı grup bulunamadı.
                                            </td>
                                        </tr>
                                    @endforelse
                                @endisset
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @isset($groups)
        @foreach ($groups as $group)
            @if ($group->permissions && $group->permissions->count() > 0)
                <div class="modal fade" id="bulkModal_{{ $group->group_secret_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('admin.groups.bulkDetachPermissions') }}" method="POST">
                                @csrf
                                <input type="hidden" name="group_secret_id" value="{{ $group->group_secret_id }}">

                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fs-6 fw-bold text-dark">
                                        {{ $group->group_name }} - Toplu Yetki Kaldırma
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                        <div class="form-check m-0">
                                            <input class="form-check-input select-all-modal-perms" type="checkbox"
                                                id="selectAllModal_{{ $group->group_secret_id }}"
                                                data-group-id="{{ $group->group_secret_id }}">
                                            <label class="form-check-label small fw-bold text-secondary"
                                                for="selectAllModal_{{ $group->group_secret_id }}" style="cursor: pointer;">
                                                Tümünü Seç / Kaldır
                                            </label>
                                        </div>
                                        <span class="text-muted small">Toplam: {{ $group->permissions->count() }}</span>
                                    </div>

                                    <div class="border rounded p-3 bg-light" style="max-height: 250px; overflow-y: auto;">
                                        @foreach ($group->permissions as $perm)
                                            <div class="form-check my-2">
                                                <input
                                                    class="form-check-input modal-perm-checkbox-{{ $group->group_secret_id }}"
                                                    type="checkbox" name="perm_secret_ids[]"
                                                    value="{{ $perm->perm_secret_id }}"
                                                    id="modal_p_{{ $group->group_secret_id }}_{{ $perm->perm_secret_id }}">
                                                <label class="form-check-label font-monospace small"
                                                    for="modal_p_{{ $group->group_secret_id }}_{{ $perm->perm_secret_id }}">
                                                    {{ $perm->perm_name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-light btn-sm"
                                        data-bs-dismiss="modal">İptal</button>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Seçilen yetkileri gruptan kaldırmak istediğinize emin misiniz?');">
                                        Seçilenleri Kaldır
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endisset

    <form id="singleDeleteForm" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkAllGroups = document.getElementById('checkAllGroups');
            const groupChecks = document.querySelectorAll('.group-select-check');
            const btnBulkDeleteGroups = document.getElementById('btnBulkDeleteGroups');
            const selectedGroupCount = document.getElementById('selectedGroupCount');

            function updateGroupBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.group-select-check:checked').length;
                selectedGroupCount.innerText = checkedCount;
                if (checkedCount > 0) {
                    btnBulkDeleteGroups.classList.remove('d-none');
                } else {
                    btnBulkDeleteGroups.classList.add('d-none');
                }
            }

            if (checkAllGroups) {
                checkAllGroups.addEventListener('change', function() {
                    groupChecks.forEach(cb => cb.checked = this.checked);
                    updateGroupBulkDeleteState();
                });
            }

            groupChecks.forEach(cb => {
                cb.addEventListener('change', function() {
                    if (!this.checked && checkAllGroups) checkAllGroups.checked = false;
                    updateGroupBulkDeleteState();
                });
            });

            const checkAllPerms = document.getElementById('checkAllPerms');
            const permChecks = document.querySelectorAll('.perm-select-check');
            const btnBulkDeletePerms = document.getElementById('btnBulkDeletePerms');
            const selectedPermCount = document.getElementById('selectedPermCount');

            function updatePermBulkDeleteState() {
                const checkedCount = document.querySelectorAll('.perm-select-check:checked').length;
                selectedPermCount.innerText = checkedCount;
                if (checkedCount > 0) {
                    btnBulkDeletePerms.classList.remove('d-none');
                } else {
                    btnBulkDeletePerms.classList.add('d-none');
                }
            }

            if (checkAllPerms) {
                checkAllPerms.addEventListener('change', function() {
                    permChecks.forEach(cb => cb.checked = this.checked);
                    updatePermBulkDeleteState();
                });
            }

            permChecks.forEach(cb => {
                cb.addEventListener('change', function() {
                    if (!this.checked && checkAllPerms) checkAllPerms.checked = false;
                    updatePermBulkDeleteState();
                });
            });

            document.querySelectorAll('.select-all-modal-perms').forEach(masterCheckbox => {
                masterCheckbox.addEventListener('change', function() {
                    const groupId = this.getAttribute('data-group-id');
                    const childCheckboxes = document.querySelectorAll('.modal-perm-checkbox-' +
                        groupId);
                    childCheckboxes.forEach(cb => cb.checked = this.checked);
                });
            });

            const groupSearch = document.getElementById('groupSearch');
            if (groupSearch) {
                groupSearch.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    document.querySelectorAll('#groupList .group-item').forEach(item => {
                        item.style.display = item.textContent.toLowerCase().includes(filter) ? '' :
                            'none';
                    });
                });
            }

            const permSearch = document.getElementById('permSearch');
            if (permSearch) {
                permSearch.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    document.querySelectorAll('#permList .perm-item').forEach(item => {
                        item.style.display = item.textContent.toLowerCase().includes(filter) ? '' :
                            'none';
                    });
                });
            }

            document.getElementById('selectAllGroups')?.addEventListener('click', () => {
                document.querySelectorAll('#groupList .group-checkbox').forEach(cb => cb.checked = true);
            });
            document.getElementById('deselectAllGroups')?.addEventListener('click', () => {
                document.querySelectorAll('#groupList .group-checkbox').forEach(cb => cb.checked = false);
            });

            document.getElementById('selectAllPerms')?.addEventListener('click', () => {
                document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = true);
            });
            document.getElementById('deselectAllPerms')?.addEventListener('click', () => {
                document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = false);
            });
        });

        function deleteSingleGroup(url) {
            if (confirm('Bu grubu silmek istediğinize emin misiniz?')) {
                const form = document.getElementById('singleDeleteForm');
                form.action = url;
                form.submit();
            }
        }

        function deleteSinglePerm(url) {
            if (confirm('Bu yetkiyi silmek istediğinize emin misiniz?')) {
                const form = document.getElementById('singleDeleteForm');
                form.action = url;
                form.submit();
            }
        }

        function editGroup(secretId, name, updateUrl) {
            document.getElementById('groupFormTitle').innerText = 'Grubu Düzenle';
            document.getElementById('group_name_input').value = name;
            const form = document.getElementById('groupForm');
            if (updateUrl) form.action = updateUrl;
            document.getElementById('groupSubmitBtn').innerText = 'Güncelle';
            document.getElementById('cancelGroupEditBtn').classList.remove('d-none');
        }

        function resetGroupForm() {
            document.getElementById('groupFormTitle').innerText = 'Yeni Grup Ekle';
            document.getElementById('group_name_input').value = '';
            const form = document.getElementById('groupForm');
            form.action = "{{ route('admin.groups.adding') }}";
            document.getElementById('groupSubmitBtn').innerText = 'Kaydet';
            document.getElementById('cancelGroupEditBtn').classList.add('d-none');
        }

        function editPerm(secretId, name, updateUrl) {
            document.getElementById('permFormTitle').innerText = 'Yetkiyi Düzenle';
            document.getElementById('perm_name_input').value = name;
            const form = document.getElementById('permForm');
            if (updateUrl) form.action = updateUrl;
            document.getElementById('permSubmitBtn').innerText = 'Güncelle';
            document.getElementById('cancelPermEditBtn').classList.add('d-none');
        }

        function resetPermForm() {
            document.getElementById('permFormTitle').innerText = 'Yeni Yetki Ekle';
            document.getElementById('perm_name_input').value = '';
            const form = document.getElementById('permForm');
            form.action = "{{ route('admin.perms.added') }}";
            document.getElementById('permSubmitBtn').innerText = 'Kaydet';
            document.getElementById('cancelPermEditBtn').classList.add('d-none');
        }
    </script>
@endsection
