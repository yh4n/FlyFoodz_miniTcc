(function(A) {
  if (!Array.prototype.forEach)
    A.forEach = A.forEach || function(action, that) {
      for (var i = 0, l = this.length; i < l; i++)
        if (i in this) action.call(that, this[i], i, this);
    };
})(Array.prototype);

var mapObject,
  markers = [],
  markersData = {
    'Sushi': [
      {
        name: 'Japa',
        location_latitude: -27.5969,
        location_longitude: -48.5495,
        map_image_url: 'img/img2.png',
        name_point: 'Japa',
        type_point: 'Sushi / Japonês',
        description_point: 'Av. Central, 100<br><strong>Horário</strong>: 11h-22h.',
        url_point: 'detail_page.html'
      },
      {
        name: 'Japan Food',
        location_latitude: -27.5975,
        location_longitude: -48.5482,
        map_image_url: 'img/img5.jfif',
        name_point: 'Japan Food',
        type_point: 'Sushi / Japonês',
        description_point: 'Rua das Flores, 200<br><strong>Horário</strong>: 11h-22h.',
        url_point: 'detail_page.html'
      }
    ],
    'Brasileiro': [
      {
        name: 'Cheiro Verde',
        location_latitude: -27.5971,
        location_longitude: -48.5470,
        map_image_url: 'img/img6.jfif',
        name_point: 'Cheiro Verde',
        type_point: 'Brasileiro / Caseiro',
        description_point: 'Rua Brasil, 45<br><strong>Horário</strong>: 10h-20h.',
        url_point: 'detail_page.html'
      }
    ],
    'Chines': [
      {
        name: 'China Town',
        location_latitude: -27.5982,
        location_longitude: -48.5503,
        map_image_url: 'img/img4.jpg',
        name_point: 'China Town',
        type_point: 'Chinês / Tailandês',
        description_point: 'Av. Ásia, 88<br><strong>Horário</strong>: 11h-23h.',
        url_point: 'detail_page.html'
      }
    ],
    'Mexicano': [
      {
        name: 'Taco Mexican',
        location_latitude: -27.5990,
        location_longitude: -48.5488,
        map_image_url: 'img/img1.jpg',
        name_point: 'Taco Mexican',
        type_point: 'Mexicano / Americano',
        description_point: 'Rua México, 300<br><strong>Horário</strong>: 12h-23h.',
        url_point: 'detail_page.html'
      }
    ],
    'Pizza': [
      {
        name: 'La Masseria',
        location_latitude: -27.6001,
        location_longitude: -48.5479,
        map_image_url: 'img/img3.jpg',
        name_point: 'La Masseria',
        type_point: 'Italiano / Pizza',
        description_point: 'Av. Itália, 150<br><strong>Horário</strong>: 18h-23h.',
        url_point: 'detail_page.html'
      }
    ]
  };

var mapOptions = {
  zoom: 15,
  center: new google.maps.LatLng(-27.5975, -48.5482),
  mapTypeId: google.maps.MapTypeId.ROADMAP,
  mapTypeControl: false,
  panControl: false,
  zoomControl: true,
  zoomControlOptions: {
    style: google.maps.ZoomControlStyle.LARGE,
    position: google.maps.ControlPosition.RIGHT_BOTTOM
  },
  scrollwheel: false,
  streetViewControl: true,
  streetViewControlOptions: {
    position: google.maps.ControlPosition.RIGHT_BOTTOM
  },
  styles: [
    {
      featureType: "landscape",
      stylers: [
        { hue: "#FFBB00" },
        { saturation: 43.4 },
        { lightness: 37.6 },
        { gamma: 1 }
      ]
    },
    {
      featureType: "road.highway",
      stylers: [
        { hue: "#FFC200" },
        { saturation: -61.8 },
        { lightness: 45.6 },
        { gamma: 1 }
      ]
    },
    {
      featureType: "road.arterial",
      stylers: [
        { hue: "#FF0300" },
        { saturation: -100 },
        { lightness: 51.2 },
        { gamma: 1 }
      ]
    },
    {
      featureType: "road.local",
      stylers: [
        { hue: "#FF0300" },
        { saturation: -100 },
        { lightness: 52 },
        { gamma: 1 }
      ]
    },
    {
      featureType: "water",
      stylers: [
        { hue: "#0078FF" },
        { saturation: -13.2 },
        { lightness: 2.4 },
        { gamma: 1 }
      ]
    },
    {
      featureType: "poi",
      stylers: [
        { hue: "#00FF6A" },
        { saturation: -1.1 },
        { lightness: 11.2 },
        { gamma: 1 }
      ]
    }
  ]
};

mapObject = new google.maps.Map(document.getElementById('map_listing'), mapOptions);

var marker;
for (var key in markersData)
  markersData[key].forEach(function(item) {
    marker = new google.maps.Marker({
      position: new google.maps.LatLng(item.location_latitude, item.location_longitude),
      map: mapObject,
      icon: 'img/pins/' + key + '.png'
    });

    if (typeof markers[key] === 'undefined') markers[key] = [];
    markers[key].push(marker);

    google.maps.event.addListener(marker, 'click', function() {
      closeInfoBox();
      getInfoBox(item).open(mapObject, this);
      mapObject.setCenter(new google.maps.LatLng(item.location_latitude, item.location_longitude));
    });
  });

function hideAllMarkers() {
  for (var key in markers)
    markers[key].forEach(function(marker) {
      marker.setMap(null);
    });
}

function closeInfoBox() {
  document.querySelectorAll('div.infoBox').forEach(el => el.remove());
}

function getInfoBox(item) {
  return new InfoBox({
    content:
      '<div class="marker_info" id="marker_info">' +
      '<img src="' + item.map_image_url + '" alt=""/>' +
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

function onHtmlClick(location_type, key) {
  google.maps.event.trigger(markers[location_type][key], "click");
}
