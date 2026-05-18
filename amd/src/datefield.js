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
 * Modern date profile field - converts text input to date input.
 *
 * @module     profilefield_moderndate/datefield
 * @copyright  2026 David Herney @ BambuCo
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    return {
        /**
         * Initialise the date field.
         *
         * @param {string} elementId The element ID.
         * @param {string} min The min date (YYYY-MM-DD) or empty.
         * @param {string} max The max date (YYYY-MM-DD) or empty.
         */
        init: function(elementId, min, max) {
            var field = document.getElementById(elementId);
            if (!field) {
                return;
            }

            field.type = 'date';

            if (min) {
                field.setAttribute('min', min);
            }

            if (max) {
                field.setAttribute('max', max);
            }
        }
    };
});
