$('#collapseMap').on('shown.bs.collapse', function (e) {
  (function (A) {
    if (!Array.prototype.forEach)
      A.forEach = A.forEach || function (action, that) {
        for (var i = 0, l = this.length; i < l; i++)
          if (i in this)
            action.call(that, this[i], i, this);
      };
  })(Array.prototype);

  var mapObject,
    markers = [],
    markersData = {
      'Mexican': [{
        name: 'Taco Mexican',
        location_latitude: -28.6775,
        location_longitude: -49.3699,
        map_image_url: 'img/img1.jpg',
        name_point: 'Taco Mexican',
        type_point: 'Mexicana / Americana',
        description_point: 'Rua da Gastronomia, Criciúma<br><strong>Horário:</strong> 11h às 23h',
        url_point: 'RES1.html'
      }],
      'Pizza': [{
        name: 'La Massaria',
        location_latitude: -28.7155,
        location_longitude: -49.2947,
        map_image_url: 'img/img3.jpg',
        name_point: 'La Massaria',
        type_point: 'Italiana / Pizza',
        description_point: 'Av. Içara, Centro<br><strong>Horário:</strong> 18h às 23h',
        url_point: 'RES2.html'
      }],
      'Sushi': [{
        name: 'Japan Food',
        location_latitude: -28.6720,
        location_longitude: -49.3770,
        map_image_url: 'img/img5.jfif',
        name_point: 'Japan Food',
        type_point: 'Japonesa',
        description_point: 'Shopping Della, Criciúma<br><strong>Horário:</strong> 10h às 22h',
        url_point: 'RES3.html'
      },
      {
        name: 'Japa',
        location_latitude: -28.6900,
        location_longitude: -49.3080,
        map_image_url: 'img/img2.png',
        name_point: 'Japa',
        type_point: 'Japonesa',
        description_point: 'Centro, Içara<br><strong>Horário:</strong> 17h às 23h',
        url_point: 'RES4.html'
      }],
      'Healthy': [{
        name: 'Cheiro Verde',
        location_latitude: -28.6802,
        location_longitude: -49.3690,
        map_image_url: 'img/img6.jfif',
        name_point: 'Cheiro Verde',
        type_point: 'Brasileira / Saudável',
        description_point: 'Rua São José, Criciúma<br><strong>Horário:</strong> 11h às 14h',
        url_point: 'RES5.html'
      }],
      'Chinese': [{
        name: 'China Town',
        location_latitude: -28.6840,
        location_longitude: -49.3655,
        map_image_url: 'img/img4.jpg',
        name_point: 'China Town',
        type_point: 'Chinesa / Tailandesa',
        description_point: 'Av. Centenário, Criciúma<br><strong>Horário:</strong> 11h às 22h',
        url_point: 'RES6.html'
      }]
    };

  var mapOptions = {
    zoom: 13,
    center: new google.maps.LatLng(-28.6789, -49.3697),
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    mapTypeControl: false,
    panControl: false,
    zoomControl: true,
    zoomControlOptions: {
      style: google.maps.ZoomControlStyle.LARGE,
      position: google.maps.ControlPosition.TOP_LEFT
    },
    scrollwheel: false,
    scaleControl: false,
    streetViewControl: true,
    styles: []
  };

  mapObject = new google.maps.Map(document.getElementById('map'), mapOptions);

  for (var key in markersData)
    markersData[key].forEach(function (item) {
      var marker = new google.maps.Marker({
        position: new google.maps.LatLng(item.location_latitude, item.location_longitude),
        map: mapObject,
        icon: 'img/pins/' + key + '.png',
      });

      if (typeof markers[key] === 'undefined') markers[key] = [];
      markers[key].push(marker);

      google.maps.event.addListener(marker, 'click', function () {
        closeInfoBox();
        getInfoBox(item).open(mapObject, this);
        mapObject.setCenter(new google.maps.LatLng(item.location_latitude, item.location_longitude));
      });
    });

  function hideAllMarkers() {
    for (var key in markers)
      markers[key].forEach(function (marker) {
        marker.setMap(null);
      });
  }

  function closeInfoBox() {
    $('div.infoBox').remove();
  }

  function getInfoBox(item) {
    return new InfoBox({
      content:
        '<div class="marker_info" id="marker_info">' +
        '<img src="' + item.map_image_url + '" alt="" style="width:100px;height:75px;object-fit:cover;"/>' +
        '<h3>' + item.name_point + '</h3>' +
        '<em>' + item.type_point + '</em>' +
        '<span>' + item.description_point + '</span>' +
        '<a href="' + item.url_point + '" class="btn_1">Detalhes</a>' +
        '</div>',
      disableAutoPan: false,
      maxWidth: 0,
      pixelOffset: new google.maps.Size(10, 110),
      closeBoxMargin: '5px -20px 2px 2px',
      closeBoxURL: "http://www.google.com/intl/en_us/mapfiles/close.gif",
      isHidden: false,
      alignBottom: true,
      pane: 'floatPane',
      enableEventPropagation: true
    });
  }
});
