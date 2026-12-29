document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const sidebarBackdrop = document.querySelector('.sidebar-backdrop');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const searchBox = document.querySelector('.search-box');
    const searchInput = document.querySelector('[data-page-search]');
    const adminPlanFilter = document.querySelector('[data-admin-plan-filter]');
    const toast = document.querySelector('[data-demo-toast]');
    let toastTimer;
    let selectedTaskStatus = 'all';
    let selectedNoteCategory = 'all';

    const closeSidebar = () => {
        sidebar?.classList.remove('is-open');
        sidebarBackdrop?.classList.remove('is-visible');
        sidebarToggle?.setAttribute('aria-expanded', 'false');
    };

    sidebarToggle?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.toggle('is-open') ?? false;
        sidebarBackdrop?.classList.toggle('is-visible', isOpen);
        sidebarToggle.setAttribute('aria-expanded', String(isOpen));
    });

    sidebarBackdrop?.addEventListener('click', closeSidebar);
    searchBox?.addEventListener('click', () => {
        if (window.matchMedia('(max-width: 600px)').matches) {
            searchBox.classList.add('search-open');
            searchInput?.focus();
        }
    });

    searchInput?.addEventListener('blur', () => {
        if (window.matchMedia('(max-width: 600px)').matches && !searchInput.value) {
            searchBox?.classList.remove('search-open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
            if (searchInput && document.activeElement === searchInput) {
                searchInput.blur();
            }
        }

        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k' && searchInput) {
            event.preventDefault();
            searchInput.focus();
        }
    });

    const showToast = () => {
        if (!toast) {
            return;
        }

        toast.hidden = false;
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 3200);
    };

    document.querySelectorAll('[data-demo-action]').forEach((element) => {
        element.addEventListener('click', showToast);
        if (element.getAttribute('role') === 'button') {
            element.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    showToast();
                }
            });
        }
    });

    const searchableItems = [...document.querySelectorAll('[data-search-item]')];
    const emptyState = document.querySelector('[data-filter-empty]');
    const applySearch = () => {
        if (!searchInput || searchableItems.length === 0) {
            return;
        }

        const query = searchInput.value.trim().toLocaleLowerCase('id');
        const selectedAdminPlan = adminPlanFilter?.value ?? 'all';
        let visibleCount = 0;

        searchableItems.forEach((item) => {
            const matchesSearch = item.textContent.toLocaleLowerCase('id').includes(query);
            const matchesAdminPlan = !item.dataset.adminPlan
                || selectedAdminPlan === 'all'
                || item.dataset.adminPlan === selectedAdminPlan;
            const matchesTask = !item.dataset.taskStatus
                || selectedTaskStatus === 'all'
                || item.dataset.taskStatus === selectedTaskStatus;
            const matchesNote = !item.dataset.noteCategory
                || selectedNoteCategory === 'all'
                || item.dataset.noteCategory === selectedNoteCategory;
            const matches = matchesSearch && matchesAdminPlan && matchesTask && matchesNote;
            item.hidden = !matches;
            visibleCount += Number(matches);
        });

        if (emptyState) {
            emptyState.hidden = visibleCount > 0;
        }
    };

    searchInput?.addEventListener('input', applySearch);
    adminPlanFilter?.addEventListener('change', applySearch);

    const adminTabLinks = [...document.querySelectorAll('.admin-tabs a[href^="#"]')];
    const updateAdminTab = () => {
        if (adminTabLinks.length === 0) {
            return;
        }

        const activeHash = window.location.hash || adminTabLinks[0].hash;

        adminTabLinks.forEach((link) => {
            const isActive = link.hash === activeHash;
            link.classList.toggle('active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    window.addEventListener('hashchange', updateAdminTab);
    updateAdminTab();

    const taskFilterButtons = [...document.querySelectorAll('[data-task-filter]')];
    const taskSelect = document.querySelector('[data-task-select]');

    const applyTaskFilter = (status) => {
        selectedTaskStatus = status;

        taskFilterButtons.forEach((button) => {
            const selected = button.dataset.taskFilter === status;
            button.classList.toggle('selected', selected);
            button.setAttribute('aria-pressed', String(selected));
        });

        applySearch();
    };

    taskFilterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            applyTaskFilter(button.dataset.taskFilter);
            if (taskSelect) {
                taskSelect.value = button.dataset.taskFilter;
            }
        });
    });

    taskSelect?.addEventListener('change', () => applyTaskFilter(taskSelect.value));

    const noteFilterButtons = [...document.querySelectorAll('[data-note-filter]')];

    noteFilterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            selectedNoteCategory = button.dataset.noteFilter;

            noteFilterButtons.forEach((filterButton) => {
                const selected = filterButton === button;
                filterButton.classList.toggle('selected', selected);
                filterButton.setAttribute('aria-pressed', String(selected));
            });

            applySearch();
        });
    });
});
