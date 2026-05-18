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
 * Modern date profile field definition.
 *
 * @package    profilefield_moderndate
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Define modern date profile fields.
 *
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class profile_define_moderndate extends profile_define_base {
    /**
     * Returns the allowed display format options.
     *
     * @return array format => label
     */
    private static function get_display_formats(): array {
        return [
            'd/m/Y' => 'DD/MM/YYYY (31/12/2026)',
            'm/d/Y' => 'MM/DD/YYYY (12/31/2026)',
            'Y-m-d' => 'YYYY-MM-DD (2026-12-31)',
            'd-m-Y' => 'DD-MM-YYYY (31-12-2026)',
            'd.m.Y' => 'DD.MM.YYYY (31.12.2026)',
        ];
    }

    /**
     * Define the setting for a modern date custom field.
     *
     * @param moodleform $form the user form
     */
    public function define_form_specific($form) {
        $formats = self::get_display_formats();

        $form->addElement('select', 'param1', get_string('displayformat', 'profilefield_moderndate'), $formats);
        $form->setDefault('param1', 'Y-m-d');
        $form->setType('param1', PARAM_TEXT);

        $form->addElement('text', 'param2', get_string('startconstraint', 'profilefield_moderndate'));
        $form->setType('param2', PARAM_TEXT);
        $form->addHelpButton('param2', 'startconstraint', 'profilefield_moderndate');

        $form->addElement('text', 'param3', get_string('endconstraint', 'profilefield_moderndate'));
        $form->setType('param3', PARAM_TEXT);
        $form->addHelpButton('param3', 'endconstraint', 'profilefield_moderndate');

        $form->addElement('hidden', 'defaultdata', '0');
        $form->setType('defaultdata', PARAM_INT);
    }

    /**
     * Validate the data from the profile field form.
     *
     * @param stdClass $data from the add/edit profile field form
     * @param array $files
     * @return array associative array of error messages
     */
    public function define_validate_specific($data, $files) {
        $errors = [];

        if (!empty($data->param1) && !array_key_exists($data->param1, self::get_display_formats())) {
            $errors['param1'] = get_string('invalidformat', 'profilefield_moderndate');
        }

        if (!empty($data->param2) && !self::is_valid_constraint($data->param2)) {
            $errors['param2'] = get_string('invalidconstraint', 'profilefield_moderndate');
        }

        if (!empty($data->param3) && !self::is_valid_constraint($data->param3)) {
            $errors['param3'] = get_string('invalidconstraint', 'profilefield_moderndate');
        }

        return $errors;
    }

    /**
     * Preprocess data from the profile field form before it is saved.
     *
     * @param stdClass $data from the add/edit profile field form
     * @return stdClass processed data object
     */
    public function define_save_preprocess($data) {
        if (empty($data->param1) || !array_key_exists($data->param1, self::get_display_formats())) {
            $data->param1 = 'Y-m-d'; // Default format if not set or invalid.
        }

        if (empty($data->param2)) {
            $data->param2 = null;
        }

        if (empty($data->param3)) {
            $data->param3 = null;
        }

        $data->defaultdata = '0';

        return $data;
    }

    /**
     * Check if a constraint value is valid.
     *
     * Valid values: an integer (years from today) or a date in YYYY-MM-DD format.
     *
     * @param string $value
     * @return bool
     */
    private static function is_valid_constraint($value) {
        if (is_numeric($value)) {
            return true;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $date = DateTime::createFromFormat('Y-m-d', $value);
            return $date && $date->format('Y-m-d') === $value;
        }

        return false;
    }
}
