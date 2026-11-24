const fs = require('fs');

const homeHtml = fs.readFileSync('metalplus-motion-autoplay-video.html', 'utf-8');
const serviceHtml = fs.readFileSync('service-details.html', 'utf-8');

// Extract dictionary from homeHtml
const dictStart = homeHtml.indexOf('const dictionary =');
const dictEnd = homeHtml.indexOf('function setLanguage', dictStart);
const dictCode = homeHtml.substring(dictStart, dictEnd);

// Extract servicesData & slugAliases from serviceHtml
const servStart = serviceHtml.indexOf('const servicesData =');
const servEnd = serviceHtml.indexOf('const slugAliases =', servStart);
const servCode = serviceHtml.substring(servStart, servEnd);

const aliasStart = serviceHtml.indexOf('const slugAliases =');
const aliasEnd = serviceHtml.indexOf('function renderService', aliasStart);
const aliasCode = serviceHtml.substring(aliasStart, aliasEnd);

// Safely evaluate in a VM or function
const runner = new Function(dictCode + '\n' + servCode + '\n' + aliasCode + '\n' + `
  return {
    dictionary: dictionary,
    servicesData: servicesData,
    slugAliases: slugAliases
  };
`);

const result = runner();

console.log('--- EXTRACTION SUCCESS ---');
console.log('Languages in dictionary:', Object.keys(result.dictionary));
console.log('Number of services in servicesData:', Object.keys(result.servicesData).length);
console.log('Service slugs:', Object.keys(result.servicesData));
console.log('Slug aliases count:', Object.keys(result.slugAliases).length);

// Save extracted JSON for seeding and analysis
fs.writeFileSync('extracted_content.json', JSON.stringify(result, null, 2), 'utf-8');
console.log('Saved to extracted_content.json!');
