<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class CI_Pagination {
    var $base_url = '';
    var $prefix = '';
    var $suffix = '';
    var $total_rows = 0;
    var $per_page = 60;
    var $num_links = 2;
    var $cur_page = 0;
    var $use_page_numbers = FALSE;
    var $first_link = '&lsaquo; First';
    var $next_link = '&gt;';
    var $prev_link = '&lt;';
    var $last_link = 'Last &rsaquo;';
    var $uri_segment = 3;
    var $full_tag_open = '';
    var $full_tag_close = '';
    var $first_tag_open = '';
    var $first_tag_close = '&nbsp;';
    var $last_tag_open = '&nbsp;';
    var $last_tag_close = '';
    var $first_url = '';
    var $cur_tag_open = '&nbsp;<strong>';
    var $cur_tag_close = '</strong>';
    var $next_tag_open = '&nbsp;';
    var $next_tag_close = '&nbsp;';
    var $prev_tag_open = '&nbsp;';
    var $prev_tag_close = '';
    var $num_tag_open = '&nbsp;';
    var $num_tag_close = '';
    var $page_query_string = FALSE;
    var $query_string_segment = 'per_page';
    var $display_pages = TRUE;
    var $anchor_class = '';

    public function __construct($params = []) {
        if (!empty($params)) {
            $this->initialize($params);
        }
        if ($this->anchor_class != '') {
            $this->anchor_class = 'class="'.$this->anchor_class.'" ';
        }
        log_message('debug', "Pagination Class Initialized");
    }

    function initialize($params = []) {
        foreach ($params as $key => $val) {
            if (isset($this->$key)) {
                $this->$key = $val;
            }
        }
    }

    function create_links() {
        if ($this->total_rows == 0 || $this->per_page == 0) {
            return '';
        }

        $num_pages = ceil($this->total_rows / $this->per_page);
        if ($num_pages <= 1) {
            return '';
        }

        $base_page = $this->use_page_numbers ? 1 : 0;
        $CI =& get_instance();

        $this->cur_page = $this->get_cur_page($CI, $base_page);
        $this->cur_page = $this->validate_cur_page($this->cur_page, $num_pages, $base_page);
        $this->num_links = max(1, (int)$this->num_links);

        $output = '';
        $start = max(1, $this->cur_page - $this->num_links);
        $end = min($num_pages, $this->cur_page + $this->num_links);

        $output .= $this->generate_first_link($num_pages);
        $output .= $this->generate_prev_link($base_page, $CI);
        $output .= $this->generate_page_links($start, $end, $base_page);
        $output .= $this->generate_next_link($num_pages);
        $output .= $this->generate_last_link($num_pages);

        return $this->full_tag_open . $output . $this->full_tag_close;
    }

    private function get_cur_page($CI, $base_page) {
        if ($CI->config->item('enable_query_strings') || $this->page_query_string) {
            return (int)($CI->input->get($this->query_string_segment, TRUE) ?? $base_page);
        } else {
            return (int)($CI->uri->segment($this->uri_segment, $base_page));
        }
    }

    private function validate_cur_page($cur_page, $num_pages, $base_page) {
        if ($this->use_page_numbers) {
            return min(max($cur_page, $base_page), $num_pages);
        } else {
            return min(max($cur_page, 0), ($num_pages - 1) * $this->per_page);
        }
    }

    private function generate_first_link($num_pages) {
        if ($this->first_link !== FALSE && $this->cur_page > ($this->num_links + 1)) {
            $first_url = $this->first_url ?: $this->base_url;
            return $this->first_tag_open . '<a ' . $this->anchor_class . 'href="' . $first_url . '">' . $this->first_link . '</a>' . $this->first_tag_close;
        }
        return '';
    }

    private function generate_prev_link($num_pages, $CI) {
        if ($this->prev_link !== FALSE && $this->cur_page > 1) {
            $i = $this->use_page_numbers ? $this->cur_page - 1 : max(0, $this->cur_page - $this->per_page);
            $url = ($i == 0 && $this->first_url != '') ? $this->first_url : $this->base_url . ($this->prefix . $i . $this->suffix);
            return $this->prev_tag_open . '<a ' . $this->anchor_class . 'href="' . $url . '">' . $this->prev_link . '</a>' . $this->prev_tag_close;
        }
        return '';
    }

    private function generate_page_links($start, $end, $base_page) {
        $output = '';
        for ($loop = $start; $loop <= $end; $loop++) {
            $i = $this->use_page_numbers ? $loop : ($loop - 1) * $this->per_page;
            if ($this->cur_page == $loop) {
                $output .= $this->cur_tag_open . $loop . $this->cur_tag_close;
            } else {
                $n = ($i == $base_page) ? '' : $this->prefix . $i . $this->suffix;
                $output .= $this->num_tag_open . '<a ' . $this->anchor_class . 'href="' . $this->base_url . $n . '">' . $loop . '</a>' . $this->num_tag_close;
            }
        }
        return $output;
    }

    private function generate_next_link($num_pages) {
        if ($this->next_link !== FALSE && $this->cur_page < $num_pages) {
            $i = $this->use_page_numbers ? $this->cur_page + 1 : $this->cur_page + $this->per_page;
            return $this->next_tag_open . '<a ' . $this->anchor_class . 'href="' . $this->base_url . $this->prefix . $i . $this->suffix . '">' . $this->next_link . '</a>' . $this->next_tag_close;
        }
        return '';
    }

    private function generate_last_link($num_pages) {
        if ($this->last_link !== FALSE && ($this->cur_page + $this->num_links) < $num_pages) {
            $i = $this->use_page_numbers ? $num_pages : ($num_pages * $this->per_page) - $this->per_page;
            return $this->last_tag_open . '<a ' . $this->anchor_class . 'href="' . $this->base_url . $this->prefix . $i . $this->suffix . '">' . $this->last_link . '</a>' . $this->last_tag_close;
        }
        return '';
    }
}
?>
