<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <!-- start Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link " href="{{ route('tasks.index') }}">
                <i class="bi bi-grid"></i>
                <span>Список задач</span>
            </a>
        </li>
        <!-- End Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Продукты</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('tasks.index') }}">
                        <i class="bi bi-circle"></i><span>Категории</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('tasks.index') }}">
                        <i class="bi bi-circle"></i><span>Ед.измерение</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Components Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" href="{{ route('tasks.index') }}">
                <i class="bi bi-person"></i>
                <span>Клиенты</span>
            </a>
        </li><!-- End Profile Page Nav -->
    </ul>
</aside>
