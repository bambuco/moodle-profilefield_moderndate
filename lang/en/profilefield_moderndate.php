<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English language pack for Modern date.
 *
 * @package    profilefield_moderndate
 * @category   string
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['dateaftermax'] = 'The selected date must be on or before {$a}.';
$string['datebeforemin'] = 'The selected date must be on or after {$a}.';
$string['displayformat'] = 'Display format';
$string['endconstraint'] = 'End constraint';
$string['endconstraint_help'] = 'Enter a date in YYYY-MM-DD format (e.g. 2030-12-31) or an integer representing years from today (e.g. 18 means the maximum selectable date will be 18 years ago from today). Leave empty for no constraint.';
$string['invalidconstraint'] = 'Invalid constraint. Enter a date in YYYY-MM-DD format or an integer (years).';
$string['invaliddate'] = 'The date entered is not valid.';
$string['invalidformat'] = 'Invalid display format.';
$string['notset'] = 'Not set';
$string['pluginname'] = 'Modern date';
$string['privacy:metadata:profilefield_moderndate:data'] = 'Modern date user profile field user data';
$string['privacy:metadata:profilefield_moderndate:dataformat'] = 'The format of Modern date user profile field user data';
$string['privacy:metadata:profilefield_moderndate:fieldid'] = 'The ID of the profile field';
$string['privacy:metadata:profilefield_moderndate:tableexplanation'] = 'Additional profile data';
$string['privacy:metadata:profilefield_moderndate:userid'] = 'The ID of the user whose data is stored by the Modern date user profile field';
$string['startconstraint'] = 'Start constraint';
$string['startconstraint_help'] = 'Enter a date in YYYY-MM-DD format (e.g. 1950-01-01) or an integer representing years from today (e.g. 100 means the minimum selectable date will be 100 years ago from today). Leave empty for no constraint.';
