/**
 * Angular app for selecting active services
 */

var app = angular.module('erechtshare', ['dndLists']);

app.controller('ServiceSelectionController', function($scope) {
    $scope.availableServices = [
        {id:'facebook', label:'Facebook'},
        {id:'twitter', label:'Twitter'},
        // {id:'googleplus', label:'Google+'},
        {id:'whatsapp', label:'WhatsApp'},
        {id:'threema', label:'Threema'},
        {id:'pinterest', label:'Pinterest'},
        {id:'xing', label:'XING'},
        {id:'linkedin', label:'LinkedIn'},
        //{id:'reddit', label:'reddit'},
        //{id:'vk', label:'VKontakte'},
        //{id:'diaspora', label:'diaspora*'},
        //{id:'stumbleupon', label:'StumbleUpon'},
        //{id:'tumblr', label:'Tumblr'},
        //{id:'addthis', label:'AddThis'},
        //{id:'flattr', label:'Flattr'},
        //{id:'patreon', label:'Patreon'},
        //{id:'paypal', label:'PayPal'},
        //{id:'paypalme', label:'PayPal.Me'},
        //{id:'bitcoin', label:'Bitcoin'},
        {id:'printer', label:'Druckansicht'},
        {id:'info', label:'Info Button'},
        {id:'rss', label:'RSS'}];
    $scope.activatedServices = [];
    var value =  document.getElementsByName("shariff3uu_basic[services]")[0].value;
    if (value.length == 0) {
        value = 'twitter|facebook|whatsapp';
    }
    angular.forEach(value.split('|'), function(value, key) {
        var index = findWithAttr($scope.availableServices, 'id', value);
        if (index != -1) {
            var removed = $scope.availableServices.splice(index, 1);
            $scope.activatedServices.push(removed[0]);
        }
    });

    $scope.$watch('activatedServices', function(model) {
        updateInputField();
    }, true);

    $scope.addService = function(service) {
        $scope.activatedServices.push(service);
        updateInputField();
    };

    function updateInputField() {
        document.getElementsByName("shariff3uu_basic[services]")[0].value = $scope.activatedServices.map(function(model) {return model.id}).join('|');
    };

    function findWithAttr(array, attr, value) {
        for(var i = 0; i < array.length; i += 1) {
            if(array[i][attr] === value) {
                return i;
            }
        }
        return -1;
    }

});