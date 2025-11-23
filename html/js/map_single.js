$('#collapseMap').on('shown.bs.collapse', function (e) {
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
        description_point: 'Rua da Gastronomia, Criciúma<br><strong>Horário:</strong> 11h às 23h'
      }],
      'Pizza': [{
        name: 'La Massaria',
        location_latitude: -28.7155,
        location_longitude: -49.2947,
        map_image_url: 'img/img3.jpg',
        name_point: 'La Massaria',
        type_point: 'Italiana / Pizza',
        description_point: 'Av. Içara, Centro<br><strong>Horário:</strong> 18h às 23h'
      }],
      'Sushi': [{
        name: 'Japan Food',
        location_latitude: -28.6720,
        location_longitude: -49.3770,
        map_image_url: 'img/img5.jfif',
        name_point: 'Japan Food',
        type_point: 'Japonesa',
        description_point: 'Shopping Della, Criciúma<br><strong>Horário:</strong> 10h às 22h'
      },
      {
        name: 'Japa',
        location_latitude: -28.6900,
        location_longitude: -49.3080,
        map_image_url: 'img/img2.png',
        name_point: 'Japa',
        type_point: 'Japonesa',
        description_point: 'Centro, Içara<br><strong>Horário:</strong> 17h às 23h'
      }],
      'Healthy': [{
        name: 'Cheiro Verde',
        location_latitude: -28.6802,
        location_longitude: -49.3690,
        map_image_url: 'img/img6.jfif',
        name_point: 'Cheiro Verde',
        type_point: 'Brasileira / Saudável',
        description_point: 'Rua São José, Criciúma<br><strong>Horário:</strong> 11h às 14h'
      }],
      'Chinese': [{
        name: 'China Town',
        location_latitude: -28.6840,
        location_longitude: -49.3655,
        map_image_url: 'img/img4.jpg',
        name_point: 'China Town',
        type_point: 'Chinesa / Tailandesa',
        description_point: 'Av. Centenário, Criciúma<br><strong>Horário:</strong> 11h às 22h'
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
      position: google.maps.ControlPosition.TOP_RIGHT
    },
    scrollwheel: false,
    scaleControl: false,
    streetViewControl: true,
    styles: [] // Adicione seus estilos personalizados aqui
  };

  mapObject = new google.maps.Map(document.getElementById('map'), mapOptions);

  for (var key in markersData) {
    markersData[key].forEach(function (item) {
      var marker = new google.maps.Marker({
        position: new google.maps.LatLng(item.location_latitude, item.location_longitude),
        map: mapObject,
        icon: 'img/pins/' + key + '.png'
      });

      markers.push(marker);

      google.maps.event.addListener(marker, 'click', function () {
        closeInfoBox();
        getInfoBox(item).open(mapObject, this);
        mapObject.setCenter(new google.maps.LatLng(item.location_latitude, item.location_longitude));
      });
    });
  }

  function closeInfoBox() {
    $('div.infoBox').remove();
  }

  function getInfoBox(item) {
    return new InfoBox({
      content:
        '<div class="marker_info" id="marker_info">' +
        '<img src="' + item.map_image_url + '" alt=""/>' +
        '<h3>' + item.name_point + '</h3>' +
        '<em>' + item.type_point + '</em>' +
        '<span>' + item.description_point + '</span>' +
        '</div>',
      disableAutoPan: true,
      maxWidth: 0,
      pixelOffset: new google.maps.Size(35, -170),
      closeBoxMargin: '5px -20px 2px 2px',
      closeBoxURL: "http://www.google.com/intl/en_us/mapfiles/close.gif",
      isHidden: false,
      pane: 'floatPane',
      enableEventPropagation: true
    });
  }
});
