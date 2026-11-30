# Twig REPEAT Examples

Filters, functions, and custom validations available after installing this module.

## Filters

### Date Range Format
#### Basic Usage
```
{{ start_date|date_range_format(end_date, month_format, day_format) }}
{{ '2020-07-08T16:52:43'|date_range_format('2020-07-09T18:00:00') }}
{{ '2020-07-08T16:52:43'|date_range_format('2020-07-09T18:00:00', 'M', 'jS') }}
```
#### Output
```
Jul 8 - 9, 2020
Jul 8th - 9th, 2020
```

### Truncate Safe
#### Basic Usage
```
{{ string|truncate_safe(max_length, word_safe, add_ellipsis, min_word_safe_length) }}
{{ content.field_summary|render|truncate_safe(10) }}
```
#### Original
```
Lorem ipsum Lorem ipsum dolor sit amet, consectetur
```
#### Output
```
Lorem…
```

### Media Image Style
This example requires a media field (for example `field_media`).
#### Case of use
It could be useful in scenarios where it is necessary to use different image styles of the same field in the same display. (masonry grid)
#### Basic Usage
```
{{ content.field_media|media_image_style(image_style_name, key) }}
{{ content.field_media|media_image_style('thumbnail') }}
{{ content.field_media|media_image_style('thumbnail', 1) }}
<img src="{{ content.field_media|media_image_style('thumbnail') }} />
```
#### Output
```
https://base_url/sites/default/files/styles/thumbnail/public/2021-08/IMG_20200127_190131.jpg?itok=6VSlvdTT
```

### Media Image Url
This example requires a media field (for example `field_media`).
####  Basic Usage
```
{{ content.field_media|media_image_url(key) }}
{{ content.field_media|media_image_url }}
{{ content.field_media|media_image_url(1) }}
<div style="background:url({{ content.field_media|media_image_url }})> 
  This is a test 
</div>
```
####  Output
```
/sites/default/files/styles/large/public/2021-08/IMG_20200127_190131.jpg?itok=dGalzc-_
```

### Media Image Attr
This example requires a media field (for example `field_media`).
The available attributes are alt, target_id, title, width, and height
####  Basic Usage
```
{{ content.field_media|media_image_attr(attr, key) }}
{{ content.field_media|media_image_attr }}
{{ content.field_media|media_image_attr('', 1) }}
{{ content.field_media|media_image_attr('alt') }}
{{ content.field_media|media_image_attr('alt', 1) }}
<img src="my_image" alt="{{ content.field_media|media_image_attr('alt') }}" />
```
####  Output
```
This is the alternative text
```

## Functions
### Query Parameter
It allow get a variable from url: /some-page?keyword=This is a test

Basic Usage
```
{{ query_parameter('keyword', 'Default Value') }}
```
Output
```
this is a test
```

## Custom Validations
### Numeric
It allows check if the value given is a number

#### Basic Usage
```
{% if value is numeric %} do something {% endif %}
```
Output
```
do something
```

#### Case of use
On this example, it detect the index numeric in array of the drupal field to get information from entities referenced
```
{% for key, reference in content.field_references %}
  {% if key is numeric %}
    <div class="reference--{{ key }} {{ key == 0 ? 'active'}}">
      {{ 
        drupal_field(
          'field_image', 
          'paragraph', 
          reference['#paragraph'].id()
        ) 
      }}   
    </div>             
  {% endif %}
{% endfor %}
```

### Float
It allows check if the value given is a float

Basic Usage
```
{% if value is float %} do something {% endif %}
```
Output
```
do something
```
