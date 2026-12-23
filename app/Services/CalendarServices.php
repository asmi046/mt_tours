<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class CalendarServices
{
    public static function get_month_year($date)
    {
        return self::get_month($date).' '.date('Y', strtotime($date));
    }

    public static function get_month($date)
    {
        $monthes = [
            1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
            5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
            9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь',
        ];

        return $monthes[(date('n', strtotime($date)))];
    }

    public static function get_dey($date)
    {
        $days = [
            'воскресенье', 'понедельник', 'вторник', 'среда',
            'четверг', 'пятница', 'суббота',
        ];

        return $days[(date('w', strtotime($date)))];
    }

    /**
     * Вывод календаря на один месяц.
     */
    public static function getMonth($month, $year, $events = [])
    {
        $prazdniki = [
            '1.1.2025',
            '2.1.2025',
            '3.1.2025',
            '4.1.2025',
            '5.1.2025',
            '6.1.2025',
            '7.1.2025',
            '8.1.2025',

            '1.5.2025',
            '2.5.2025',
            '8.5.2025',
            '9.5.2025',
            '12.6.2025',
            '13.6.2025',
            '14.6.2025',
            '15.6.2025',
            '3.11.2025',
            '4.11.2025',
            '31.12.2025',
            '1.1.2026',
            '2.1.2026',
            '3.1.2026',
            '4.1.2026',
            '5.1.2026',
            '6.1.2026',
            '7.1.2026',
            '8.1.2026',
            '9.1.2026',
            '10.1.2026',
            '11.1.2026',
            '31.1.2026',
            '9.3.2026',
            '1.5.2026',
            '11.5.2026',
            '12.6.2026',
            '31.12.2026',

            '1.1.2027',
            '4.1.2027',
            '5.1.2027',
            '6.1.2027',
            '7.1.2027',
            '8.1.2027',
        ];

        $work_wih = [
            '27.4.2024',
            '2.11.2024',
            '28.12.2024',
        ];

        $months = [
            1 => 'Январь',
            2 => 'Февраль',
            3 => 'Март',
            4 => 'Апрель',
            5 => 'Май',
            6 => 'Июнь',
            7 => 'Июль',
            8 => 'Август',
            9 => 'Сентябрь',
            10 => 'Октябрь',
            11 => 'Ноябрь',
            12 => 'Декабрь',
        ];

        $month = intval($month);
        $year = intval($year);
        $out = '
		<div class="calendar-item">

			<table>
				<tr>
					<th><span class="dn_p">Понедельник</span> <span class="dn_s">Пн</span></th>
					<th><span class="dn_p">Вторник</span> <span class="dn_s">Вт</span></th>
					<th><span class="dn_p">Среда</span> <span class="dn_s">Ср</span></th>
					<th><span class="dn_p">Четверг</span> <span class="dn_s">Чт</span></th>
					<th><span class="dn_p">Пятница</span> <span class="dn_s">Пт</span></th>
					<th class="vihodnoi"><span class="dn_p">Суббота</span> <span class="dn_s">Сб</span></th>
					<th class="vihodnoi"><span class="dn_p">Воскресенье</span> <span class="dn_s">Вс</span></th>
				</tr>';

        $day_week = date('N', mktime(0, 0, 0, $month, 1, $year));
        $day_week--;

        $out .= '<tr>';
        $row_open = true;

        $days_counter = 0;
        $days_month = date('t', mktime(0, 0, 0, $month, 1, $year));
        $t_index = 0;

        if ($day_week > 0) {
            $prev_month = $month - 1;
            $prev_year = $year;
            if ($prev_month == 0) {
                $prev_month = 12;
                $prev_year--;
            }
            $prev_days_month = date('t', mktime(0, 0, 0, $prev_month, 1, $prev_year));
            $first_day = $prev_days_month - $day_week + 1;
            for ($x = 0; $x < $day_week; $x++) {
                $out .= self::renderDayCell($first_day + $x, $prev_month, $prev_year, $events, $prazdniki, $work_wih, $t_index);
            }
        }

        for ($day = 1; $day <= $days_month; $day++) {
            $out .= self::renderDayCell($day, $month, $year, $events, $prazdniki, $work_wih, $t_index);

            if ($day_week == 6) {
                $out .= '</tr>';
                $row_open = false;
                if (($days_counter + 1) != $days_month) {
                    $out .= '<tr>';
                    $row_open = true;
                }
                $day_week = -1;
            }

            $day_week++;
            $days_counter++;
        }

        if ($day_week != 0) {
            $next_month = $month + 1;
            $next_year = $year;
            if ($next_month == 13) {
                $next_month = 1;
                $next_year++;
            }
            for ($extra_day = 1; $extra_day <= (7 - $day_week); $extra_day++) {
                $out .= self::renderDayCell($extra_day, $next_month, $next_year, $events, $prazdniki, $work_wih, $t_index);
            }
        }

        $out .= ($row_open ? '</tr>' : '').'</table></div>';

        return $out;
    }

    /**
     * Рендер одной ячейки календаря.
     */
    private static function renderDayCell($day, $month, $year, $events, $prazdniki, $work_wih, &$t_index)
    {
        $date_str = $day.'.'.$month.'.'.$year;

        $weekday = (int) date('N', mktime(0, 0, 0, $month, $day, $year)) - 1;

        $vihodnoi = '';
        if (($weekday == 5 || $weekday == 6) && ! in_array($date_str, $work_wih)) {
            $vihodnoi = 'vihodnoi';
        }
        if (in_array($date_str, $prazdniki)) {
            $vihodnoi = 'vihodnoi';
        }

        if (date('j.n.Y') == $date_str) {
            $class = 'today';
        } elseif (time() > strtotime($date_str)) {
            $class = 'last';
        } else {
            $class = '';
        }

        $event_show = false;
        $event_text = [];

        if (! empty($events)) {
            foreach ($events as $date => $text) {
                $parts = explode('.', $date);
                if (count($parts) == 3) {
                    $y = explode(' ', $parts[2]);
                    if (count($y) == 2) {
                        $parts[2] = $y[0];
                    }
                    if ($day == intval($parts[0]) && $month == intval($parts[1]) && $year == $parts[2]) {
                        $event_show = true;
                        $event_text[] = $text;
                    }
                } elseif (count($parts) == 2) {
                    if ($day == intval($parts[0]) && $month == intval($parts[1])) {
                        $event_show = true;
                        $event_text[] = $text;
                    }
                } elseif ($day == intval($parts[0])) {
                    $event_show = true;
                    $event_text[] = $text;
                }
            }
        }

        $day_name = self::get_dey($date_str);

        if ($event_show) {
            $out = '<td class="calendar-day '.$class.' '.$vihodnoi.' event">';
            $out .= '<div class="dey_card">';
            $out .= '<div class="data">';
            $out .= $day." <span class='mobile_dey'>".$day_name.'</span>';
            $out .= '</div>';

            foreach ($event_text[0] as $event_elem) {
                $empty_class = ! empty($event_elem['empty']) ? 'empty_card' : '';

                $out .= '<a id="tcard_'.$t_index.'"  href="'.$event_elem['post_lnk'].'" class="calendar-tur-elem '.$empty_class.'">';
                $out .= '<div class="img_wraper">';
                $out .= '<img src="'.(isset($event_elem['post_thumbinal']) ? Storage::url($event_elem['post_thumbinal']) : '').'">';
                if (isset($event_elem['soldout']) && ($event_elem['soldout'] == true)) {
                    $out .= '<img class="soldout" src="'.asset('img/soldout.webp').'">';
                }
                $out .= '</div>';

                $out .= '<div class="all_info">'.($event_elem['all_info'] ? html_entity_decode($event_elem['all_info']) : '').'</div>';
                $out .= '</a>';

                $out .= '<div data-target="modal-js-example" data-cardid="'.$t_index.'" class="calendar-tur-mobile js-modal-trigger '.$empty_class.'">';
                $out .= '<img src="'.(isset($event_elem['post_thumbinal']) ? Storage::url($event_elem['post_thumbinal']) : '').'">';
                if (isset($event_elem['soldout']) && ($event_elem['soldout'] == true)) {
                    $out .= '<img class="soldout" src="'.asset('img/soldout.webp').'">';
                }
                $out .= '</div>';

                $t_index++;
            }

            $out .= '</div>';
            $out .= '</td>';
        } else {
            $out = '<td class="calendar-day '.$class.' '.$vihodnoi.' no_event">';
            $out .= '<div class="dey_card">';
            $out .= '<div class="data">';
            $out .= $day." <span class='mobile_dey'>".$day_name.'</span>';
            $out .= '</div>';
            $out .= '</div>';
            $out .= '</td>';
        }

        return $out;
    }

    /**
     * Вывод календаря на несколько месяцев.
     */
    public static function getInterval($start, $end, $events = [])
    {
        $curent = explode('.', $start);
        $curent[0] = intval($curent[0]);

        $end = explode('.', $end);
        $end[0] = intval($end[0]);

        $begin = true;
        $out = '<div class="calendar-wrp">';
        do {
            $out .= self::getMonth($curent[0], $curent[1], $events);

            if ($curent[0] == $end[0] && $curent[1] == $end[1]) {
                $begin = false;
            }

            $curent[0]++;
            if ($curent[0] == 13) {
                $curent[0] = 1;
                $curent[1]++;
            }
        } while ($begin == true);

        $out .= '</div>';

        return $out;
    }
}
