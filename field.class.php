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
 * Modern date profile field.
 *
 * @package    profilefield_moderndate
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Handles displaying and editing the modern date field.
 *
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class profile_field_moderndate extends profile_field_base {
    /**
     * Add the field to the edit form.
     *
     * @param moodleform $mform
     */
    public function edit_field_add($mform) {
        global $PAGE;

        $mform->addElement('text', $this->inputname, format_string($this->field->name));
        $mform->setType($this->inputname, PARAM_TEXT);

        $min = $this->resolve_constraint($this->field->param2);
        $max = $this->resolve_constraint($this->field->param3);

        $PAGE->requires->js_call_amd('profilefield_moderndate/datefield', 'init', [
            'id_' . $this->inputname,
            $min,
            $max,
        ]);
    }

    /**
     * Loads a user object with data for this field ready for the edit profile form.
     *
     * Converts unixtime to YYYY-MM-DD for the date input.
     *
     * @param stdClass $user a user object
     */
    public function edit_load_user_data($user) {
        if ($this->data !== null) {
            $user->{$this->inputname} = $this->convert_timestamp_to_date($this->data);
        }
    }

    /**
     * Sets the default data for the field in the form object.
     *
     * @param MoodleQuickForm $mform instance of the moodleform class
     */
    public function edit_field_set_default($mform) {
        $mform->setDefault($this->inputname, $this->convert_timestamp_to_date($this->field->defaultdata));
    }

    /**
     * Set the value for the field when it is locked.
     *
     * @param MoodleQuickForm $mform instance of the moodleform class
     */
    public function edit_field_set_locked($mform) {
        if (!$mform->elementExists($this->inputname)) {
            return;
        }
        if ($this->is_locked() && !has_capability('moodle/user:update', context_system::instance())) {
            $mform->hardFreeze($this->inputname);
            $mform->setConstant($this->inputname, $this->convert_timestamp_to_date($this->data));
        }
    }

    /**
     * Convert a unixtime value to YYYY-MM-DD string for the date input.
     *
     * @param mixed $value
     * @return string
     */
    private function convert_timestamp_to_date($value) {
        if (!empty($value) && is_numeric($value) && (int)$value > 0) {
            $date = new DateTime('@' . (int)$value);
            $date->setTimezone(core_date::get_user_timezone_object());
            return $date->format('Y-m-d');
        }
        return '';
    }

    /**
     * Preprocess data before saving to database.
     *
     * Converts from YYYY-MM-DD to unixtime.
     *
     * @param string|int $data datetime to be converted
     * @param stdClass $datarecord The object that will be used to save the record
     * @return int timestamp
     */
    public function edit_save_data_preprocess($data, $datarecord) {
        if (empty($data)) {
            return 0;
        }

        if (is_numeric($data)) {
            return (int)$data;
        }

        $date = DateTime::createFromFormat('Y-m-d', $data);
        if ($date) {
            return make_timestamp($date->format('Y'), $date->format('m'), $date->format('d'), 12, 0, 0);
        }

        return 0;
    }

    /**
     * Display the data for this field.
     *
     * @return string
     */
    public function display_data() {
        if (empty($this->data)) {
            return get_string('notset', 'profilefield_moderndate');
        }

        $format = !empty($this->field->param1) ? $this->field->param1 : 'Y-m-d';
        $date = new DateTime('@' . (int)$this->data);
        $date->setTimezone(core_date::get_user_timezone_object());

        return $date->format($format);
    }

    /**
     * Check if the field data is considered empty.
     *
     * @return boolean
     */
    public function is_empty() {
        return empty($this->data);
    }

    /**
     * Return the field type and null properties.
     *
     * @return array the param type and null property
     */
    public function get_field_properties() {
        return [PARAM_TEXT, NULL_ALLOWED];
    }

    /**
     * Validate the submitted value against the configured date range constraints.
     *
     * @param stdClass $usernew
     * @return array associative array of error messages keyed by field name
     */
    public function edit_validate($usernew) {
        $errors = parent::edit_validate($usernew);

        $value = $usernew->{$this->inputname} ?? '';

        if (empty($value) || is_numeric($value)) {
            return $errors;
        }

        $submitted = DateTime::createFromFormat('Y-m-d', $value);
        if (!$submitted || $submitted->format('Y-m-d') !== $value) {
            $errors[$this->inputname] = get_string('invaliddate', 'profilefield_moderndate');
            return $errors;
        }

        $submitted->setTime(12, 0, 0);
        $displayformat = !empty($this->field->param1) ? $this->field->param1 : 'd/m/Y';

        $min = $this->resolve_constraint($this->field->param2);
        if (!empty($min)) {
            $mindate = DateTime::createFromFormat('Y-m-d', $min);
            $mindate->setTime(12, 0, 0);
            if ($submitted < $mindate) {
                $errors[$this->inputname] = get_string(
                    'datebeforemin',
                    'profilefield_moderndate',
                    $mindate->format($displayformat)
                );
            }
        }

        $max = $this->resolve_constraint($this->field->param3);
        if (!empty($max) && !isset($errors[$this->inputname])) {
            $maxdate = DateTime::createFromFormat('Y-m-d', $max);
            $maxdate->setTime(12, 0, 0);
            if ($submitted > $maxdate) {
                $errors[$this->inputname] = get_string(
                    'dateaftermax',
                    'profilefield_moderndate',
                    $maxdate->format($displayformat)
                );
            }
        }

        return $errors;
    }

    /**
     * Check if the field should convert the raw data into user-friendly data when exporting.
     *
     * @return bool
     */
    public function is_transform_supported(): bool {
        return true;
    }

    /**
     * Resolve a constraint value to a YYYY-MM-DD date string.
     *
     * @param string|null $value An integer (years from today) or a date YYYY-MM-DD.
     * @return string Date in YYYY-MM-DD format or empty string.
     */
    private function resolve_constraint($value) {
        if (empty($value) && $value !== '0') {
            return '';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        if (is_numeric($value)) {
            $date = new DateTime('now', core_date::get_user_timezone_object());
            $years = (int)$value;
            $date->modify("-{$years} years");
            return $date->format('Y-m-d');
        }

        return '';
    }
}
