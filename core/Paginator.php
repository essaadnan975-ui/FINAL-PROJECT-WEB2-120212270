<?php
// clinicdesk/core/Paginator.php

class Paginator {
    private $limit;
    private $page;
    private $total;

    public function __construct($total, $limit, $page) {
        $this->total = $total;
        $this->limit = $limit;
        $this->page = $page;
    }

    public function getOffset() {
        return ($this->page - 1) * $this->limit;
    }

    public function createLinks($links) {
        if ($this->limit == 'all') {
            return '';
        }

        $last = ceil($this->total / $this->limit);
        
        $html = '<ul class="pagination pagination-sm m-0 float-right">';

        $class = ($this->page == 1) ? "disabled" : "";
        $prevPage = ($this->page > 1) ? $this->page - 1 : 1;
        $html .= '<li class="page-item ' . $class . '"><a class="page-link" href="?page=' . $prevPage . '">&laquo;</a></li>';

        for ($i = 1; $i <= $last; $i++) {
            $class = ($this->page == $i) ? "active" : "";
            $html .= '<li class="page-item ' . $class . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
        }

        $class = ($this->page == $last) ? "disabled" : "";
        $nextPage = ($this->page < $last) ? $this->page + 1 : $last;
        $html .= '<li class="page-item ' . $class . '"><a class="page-link" href="?page=' . $nextPage . '">&raquo;</a></li>';

        $html .= '</ul>';

        return $html;
    }
}
