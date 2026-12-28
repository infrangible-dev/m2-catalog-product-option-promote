/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery'
], function ($) {
    'use strict';

    /**
     * Allows the form of a field to send files.
     *
     * @param {Object} config
     * @param {HTMLElement} element
     */
    return function (config, element) {
        $(element).closest('form').attr('enctype', 'multipart/form-data');
    };
});
