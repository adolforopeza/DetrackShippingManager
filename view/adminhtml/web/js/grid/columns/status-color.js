define([
    'Magento_Ui/js/grid/columns/column'
], function (Column) {
    'use strict';

    return Column.extend({

        getStatusClass: function (row) {
            var status = row[this.index] ? row[this.index].toString() : '';
            return status.toLowerCase()
                         .trim()
                         .replace(/\s+/g, '_'); 
        }
    });
});