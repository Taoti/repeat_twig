# Twig REPEAT Examples

Requires Drupal `10.3.x` and above, including Drupal `11.x`. Use the `2.x` releases for Drupal 9 and 10.

See [docs/examples.md](docs/examples.md) for examples of every filter, function, and custom validation this module provides.

## Help Links
- https://www.drupal.org/docs/theming-drupal/twig-in-drupal/filters-modifying-variables-in-twig-templates
- https://www.drupal.org/docs/theming-drupal/twig-in-drupal/functions-in-twig-templates
- https://www.hashbangcode.com/article/drupal-9-creating-custom-twig-functions-and-filters
- https://php.budgegeria.de/gjvtgrfg

## How add a new filter?
1. Go src/TwigExtension/TwigExtension.php
2. Add a new filter instance inside getFilters() function, in this sample, we call it ***my_new_filter_name***, the instance receives two parameters, the name of the filter and a array with the callable function.
```
  public function getFilters() {
    $filters = [

      // - Media Image Url -
      //
      // @code
      //   {# Basic usage. #}
      //   {{ content.field_media|media_image_url }}
      //
      // @endcode
      new TwigFilter('media_image_url', [$this, 'getMediaImageUrl']),

      // - *** My New Filter *** -
      //
      // @code
      //   {# Basic usage. #}
      //   {{ string|my_new_filter_name }}
      //
      // @endcode
      new TwigFilter('my_new_filter_name', [$this, 'myNewFilterFunction']),
    ];    
```
3. Add function with the logic to the filter
```
  /**
   * It is a example for add a filter.
   *
   * @param string $string
   *   The string to apply the filter, it could be other variable type, 
   *   it is anything place in left side of pipe when the filter is used string|my_filter_name.
   *
   * @param int $key
   *   It could be a optional parameter. string|my_filter_name('my_key')
   *
   * @return string
   *   The string or anything with the filter applied.
   */
  public function myNewFilterFunction(string $string, string $key = '') {
    $processed_string = $string;
    
    if (!empty($key)) {
      $processed_string .= ' - ' . $key;  
    }

    return $processed_string;
  }
```
4. That's all, the new filter could be used from any twig template 
```
{{ string|my_new_filter_name }}
```

## How add a new function?
1. Go src/TwigExtension/TwigExtension.php
2. Add a new function instance inside getFunctions() function, in this sample, we call it ***my_new_function_name***, the instance receives two parameters, the name of the function and a array with the callable function.
```
  public function getFunctions() {
    return [

      // - Query Parameter -
      //
      // @code
      //   {# Basic usage. #}
      //   {{ query_parameter('keyword', 'Default Value') }}
      //
      new TwigFunction('query_parameter', [$this, 'getQueryParameter']),

      // - *** My New Function *** -
      //
      // @code
      //   {# Basic usage. #}
      //   {{ my_new_function_name(string) }}
      //
      // @endcode
      new TwigFunction('my_new_function_name', [$this, 'myNewFunctionName']),
    ];    
```
3. Add function with the logic to make
```
  /**
   * It is a example for add a function twig.
   *
   * @param string $string
   *   The string given, it could be other variable type, 
   *
   * @return string
   *   The string or anything with the logic applied.
   */
  public function myNewFunctionName(string $string) {
    $processed_string = $string;
    
    if (!empty($processed_string)) {
      $processed_string .= ' - Hello world!!';  
    }

    return $processed_string;
  }
```
4. That's all, the new function could be used from any twig template 
```
{{ my_new_function_name('string') }}
```

## How add a new custom validation?
1. Go src/TwigExtension/TwigExtension.php
2. Add a new function instance inside getTests() function, in this sample, we call it ***my_new_test_name***, the instance receives two parameters, the name of the function and a array with the callable function.
```
  public function getTests() {
    return [
      // - *** My New Custom Validaiton *** -
      //
      // @code
      //   {# Basic usage. #}
      //   {% if value is my_new_test_name %}{% endif %}
      //
      // @endcode
      new TwigTest('my_new_test_name', [$this, 'myNewTestName']),
    ];    
```
3. Add function with the logic to make
```
  /**
   * It is a example for add a custom validation on twig.
   *
   * @param mixed $value
   *   The value given, it could be any variable type, 
   *
   * @return boolean
   *   The result of the validation, true or false.
   */
  public function myNewTestName($value) {
    return is_bool($value);
  }
```
4. That's all, the new custom validation could be used from any twig template 
```
{% if value is my_new_test_name %} do something {% endif %}
```
