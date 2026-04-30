<?php
/**
 * Render pagination links.
 *
 * @param int    $currentPage
 * @param int    $totalPages
 * @param string $baseUrl     URL tanpa query string (mis. base_url('layanan'))
 * @param array  $extraParams Tambahan query params (mis. ['q' => 'keyword'])
 * @param bool   $compact     Gunakan style compact (admin) atau publik
 */
function render_pagination(int $currentPage, int $totalPages, string $baseUrl, array $extraParams = [], bool $compact = false): string
{
    if ($totalPages <= 1) {
        return '';
    }

    $buildUrl = function (int $page) use ($baseUrl, $extraParams): string {
        $cleanParams = array_filter($extraParams, fn($v) => $v !== null && $v !== '');
        $params = array_merge($cleanParams, ['page' => $page]);
        return $baseUrl . '?' . http_build_query($params);
    };

    if ($compact) {
        // Admin style
        $html  = '<div class="pagination-wrap">';
        // Prev
        if ($currentPage > 1) {
            $html .= '<a href="' . $buildUrl($currentPage - 1) . '" class="pg-btn">&laquo;</a>';
        } else {
            $html .= '<span class="pg-btn pg-disabled">&laquo;</span>';
        }
        // Pages
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i === $currentPage) {
                $html .= '<span class="pg-btn pg-active">' . $i . '</span>';
            } elseif ($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 2) {
                $html .= '<a href="' . $buildUrl($i) . '" class="pg-btn">' . $i . '</a>';
            } elseif (abs($i - $currentPage) === 3) {
                $html .= '<span class="pg-btn pg-ellipsis">…</span>';
            }
        }
        // Next
        if ($currentPage < $totalPages) {
            $html .= '<a href="' . $buildUrl($currentPage + 1) . '" class="pg-btn">&raquo;</a>';
        } else {
            $html .= '<span class="pg-btn pg-disabled">&raquo;</span>';
        }
        $html .= '</div>';
    } else {
        // Publik style
        $html  = '<div class="pagination-wrap pagination-publik">';
        if ($currentPage > 1) {
            $html .= '<a href="' . $buildUrl($currentPage - 1) . '" class="pg-btn">&larr; Sebelumnya</a>';
        }
        // Pages
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i === $currentPage) {
                $html .= '<span class="pg-btn pg-active">' . $i . '</span>';
            } elseif ($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 1) {
                $html .= '<a href="' . $buildUrl($i) . '" class="pg-btn">' . $i . '</a>';
            } elseif (abs($i - $currentPage) === 2) {
                $html .= '<span class="pg-btn pg-ellipsis">…</span>';
            }
        }
        if ($currentPage < $totalPages) {
            $html .= '<a href="' . $buildUrl($currentPage + 1) . '" class="pg-btn">Selanjutnya &rarr;</a>';
        }
        $html .= '</div>';
    }

    return $html;
}
