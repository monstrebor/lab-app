<?php
$currentPage = $currentEquipmentPage;
$totalPages  = $totalEquipmentPages;
$pageParam   = 'equipment_page';
?>

<nav class="mt-4 flex justify-center text-xs" aria-label="Equipment Pagination">
    <ul class="inline-flex -space-x-px shadow-sm rounded-md overflow-hidden">

        <!-- Previous -->
        <li>
            <a class="flex items-center px-3 py-1 border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 transition-colors duration-200 <?= $currentPage <= 1 ? 'opacity-50 pointer-events-none' : '' ?>"
               href="?url=laboratory-index&<?= $pageParam ?>=<?= max(1, $currentPage - 1) ?>">
               <i class="fas fa-angle-left mr-1"></i> Previous
            </a>
        </li>

        <!-- Page numbers -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li>
                <a class="px-3 py-1 border-t border-b border-gray-300 text-sm font-medium transition-colors duration-200
                    <?= $currentPage == $i ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-white text-gray-600 hover:bg-gray-50' ?>"
                   href="?url=laboratory-index&<?= $pageParam ?>=<?= $i ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>

        <!-- Next -->
        <li>
            <a class="flex items-center px-3 py-1 border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 transition-colors duration-200 <?= $currentPage >= $totalPages ? 'opacity-50 pointer-events-none' : '' ?>"
               href="?url=laboratory-index&<?= $pageParam ?>=<?= min($totalPages, $currentPage + 1) ?>">
               Next <i class="fas fa-angle-right ml-1"></i>
            </a>
        </li>

    </ul>
</nav>