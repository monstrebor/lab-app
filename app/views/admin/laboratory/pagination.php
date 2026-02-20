<nav class="mt-6">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php echo $data['currentPage'] == 1 ? 'disabled' : ''; ?>">
            <a class="page-link" href="?url=laboratory/index&page=<?php echo $data['currentPage'] - 1; ?>">Previous</a>
        </li>
        <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
            <li class="page-item <?php echo $data['currentPage'] == $i ? 'active' : ''; ?>">
                <a class="page-link" href="?url=laboratory/index&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?php echo $data['currentPage'] == $data['totalPages'] ? 'disabled' : ''; ?>">
            <a class="page-link" href="?url=laboratory/index&page=<?php echo $data['currentPage'] + 1; ?>">Next</a>
        </li>
    </ul>
</nav>