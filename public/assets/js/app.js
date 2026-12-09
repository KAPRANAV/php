document.addEventListener('DOMContentLoaded', () => {
  // Mobile sidebar toggle
  const menuBtn = document.getElementById('mobileMenuBtn');
  const sidebar = document.getElementById('appSidebar');
  if (menuBtn && sidebar) {
    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('is-open');
    });
    document.addEventListener('click', (e) => {
      if (
        sidebar.classList.contains('is-open') &&
        !sidebar.contains(e.target) &&
        !menuBtn.contains(e.target)
      ) {
        sidebar.classList.remove('is-open');
      }
    });
  }

  // Dismissible flash alerts
  document.querySelectorAll('.alert-close').forEach((btn) => {
    btn.addEventListener('click', () => {
      const alert = btn.closest('.alert');
      if (alert) alert.remove();
    });
  });

  // Delete confirmation modal
  const deleteModal = document.getElementById('deleteModal');
  const deleteForm = document.getElementById('deleteModalForm');
  const deleteTargetName = document.getElementById('deleteTargetName');
  const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

  function bindDeleteButtons() {
    document.querySelectorAll('[data-delete-url]').forEach((btn) => {
      if (btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', () => {
        if (!deleteModal || !deleteForm) return;
        deleteForm.action = btn.dataset.deleteUrl;
        if (deleteTargetName) {
          deleteTargetName.textContent = btn.dataset.deleteName || 'this record';
        }
        deleteModal.classList.add('is-open');
      });
    });
  }

  bindDeleteButtons();

  if (cancelDeleteBtn && deleteModal) {
    cancelDeleteBtn.addEventListener('click', () => {
      deleteModal.classList.remove('is-open');
    });
    deleteModal.addEventListener('click', (e) => {
      if (e.target === deleteModal) {
        deleteModal.classList.remove('is-open');
      }
    });
  }

  // AJAX Live Search for Employees
  const empSearchInput = document.getElementById('employeeSearchInput');
  const empDeptFilter = document.getElementById('employeeDeptFilter');
  const empStatusFilter = document.getElementById('employeeStatusFilter');
  const empSortFilter = document.getElementById('employeeSortFilter');
  const empTableBody = document.getElementById('employeeTableBody');
  const empResultCount = document.getElementById('employeeResultCount');
  const empSearchBox = document.getElementById('employeeSearchBox');
  const empResetBtn = document.getElementById('employeeResetBtn');

  if (empTableBody && empSearchInput) {
    let debounceTimer = null;
    let activeController = null;

    const runEmployeeSearch = () => {
      const params = new URLSearchParams({
        q: empSearchInput.value.trim(),
        department_id: empDeptFilter ? empDeptFilter.value : '',
        status: empStatusFilter ? empStatusFilter.value : '',
        sort: empSortFilter ? empSortFilter.value : 'newest',
      });

      if (activeController) activeController.abort();
      activeController = new AbortController();

      if (empSearchBox) empSearchBox.classList.add('is-loading');

      const searchUrl = empTableBody.dataset.searchUrl;
      fetch(`${searchUrl}?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: activeController.signal,
      })
        .then((res) => {
          if (res.status === 401) {
            window.location.href = '/login';
            return null;
          }
          return res.json();
        })
        .then((data) => {
          if (!data) return;
          empTableBody.innerHTML = data.rows_html;
          if (empResultCount) {
            empResultCount.textContent = `${data.count} employee${data.count === 1 ? '' : 's'} shown`;
          }
          bindDeleteButtons();
        })
        .catch((err) => {
          if (err.name !== 'AbortError') {
            console.error('Employee search failed:', err);
          }
        })
        .finally(() => {
          if (empSearchBox) empSearchBox.classList.remove('is-loading');
        });
    };

    empSearchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(runEmployeeSearch, 200);
    });

    [empDeptFilter, empStatusFilter, empSortFilter].forEach((el) => {
      if (el) el.addEventListener('change', runEmployeeSearch);
    });

    if (empResetBtn) {
      empResetBtn.addEventListener('click', () => {
        empSearchInput.value = '';
        if (empDeptFilter) empDeptFilter.value = '';
        if (empStatusFilter) empStatusFilter.value = '';
        if (empSortFilter) empSortFilter.value = 'newest';
        runEmployeeSearch();
      });
    }
  }

  // AJAX Live Search for Departments
  const deptSearchInput = document.getElementById('departmentSearchInput');
  const deptTableBody = document.getElementById('departmentTableBody');
  const deptResultCount = document.getElementById('departmentResultCount');
  const deptSearchBox = document.getElementById('departmentSearchBox');

  if (deptTableBody && deptSearchInput) {
    let deptTimer = null;
    let deptController = null;

    const runDepartmentSearch = () => {
      const params = new URLSearchParams({
        q: deptSearchInput.value.trim(),
      });

      if (deptController) deptController.abort();
      deptController = new AbortController();

      if (deptSearchBox) deptSearchBox.classList.add('is-loading');

      const searchUrl = deptTableBody.dataset.searchUrl;
      fetch(`${searchUrl}?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: deptController.signal,
      })
        .then((res) => {
          if (res.status === 401) {
            window.location.href = '/login';
            return null;
          }
          return res.json();
        })
        .then((data) => {
          if (!data) return;
          deptTableBody.innerHTML = data.rows_html;
          if (deptResultCount) {
            deptResultCount.textContent = `${data.count} department${data.count === 1 ? '' : 's'} shown`;
          }
          bindDeleteButtons();
        })
        .catch((err) => {
          if (err.name !== 'AbortError') {
            console.error('Department search failed:', err);
          }
        })
        .finally(() => {
          if (deptSearchBox) deptSearchBox.classList.remove('is-loading');
        });
    };

    deptSearchInput.addEventListener('input', () => {
      clearTimeout(deptTimer);
      deptTimer = setTimeout(runDepartmentSearch, 200);
    });
  }
});
