import re
import json

with open('service-details.html', 'r', encoding='utf-8', errors='ignore') as f:
    service_html = f.read()

with open('metalplus-motion-autoplay-video.html', 'r', encoding='utf-8', errors='ignore') as f:
    home_html = f.read()

# 1. Extract dictionary
dict_idx = home_html.find('const dictionary =')
if dict_idx != -1:
    end_dict = home_html.find('function setLanguage', dict_idx)
    dict_text = home_html[dict_idx:end_dict].strip()
    print("Found dictionary in home_html! Length:", len(dict_text))
    # Let's find language keys
    lang_keys = re.findall(r'(\w+):\s*\{(?:\s*dir:\s*[\'"][^\'"]+[\'"])?', dict_text)
    print("Language keys in dictionary:", lang_keys)

# 2. Extract servicesData
idx = service_html.find('const servicesData =')
end_idx = service_html.find('const categories =', idx)
services_text = service_html[idx:end_idx].strip()

# 3. Extract categories
cat_idx = service_html.find('const categories =')
cat_end = service_html.find('let currentService', cat_idx)
cat_text = service_html[cat_idx:cat_end].strip()

print("Categories text length:", len(cat_text))

# Let's write a python converter that turns these JS objects into valid Python dicts/JSON
# JS objects have unquoted keys like: title:, category:
def js_to_json(js_str):
    # remove trailing semicolons and const name =
    js_str = re.sub(r'^(?:const|let|var)\s+\w+\s*=\s*', '', js_str)
    js_str = js_str.rstrip(';')
    # quote unquoted keys
    js_str = re.sub(r'(\b\w+\b)\s*:', r'"\1":', js_str)
    # clean trailing commas before closing braces/brackets
    js_str = re.sub(r',\s*([\]}])', r'\1', js_str)
    return js_str

# Let's test parsing servicesData
# Alternatively, write a small Node script to JSON.stringify(servicesData), JSON.stringify(dictionary), JSON.stringify(categories)!
