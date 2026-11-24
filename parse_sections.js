const fs = require('fs');

const html = fs.readFileSync('metalplus-motion-autoplay-video.html', 'utf-8');

console.log('=== HERO HEADLINE ===');
const h1Match = html.match(/<h1[^>]*>([\s\S]*?)<\/h1>/i);
if (h1Match) console.log(h1Match[1].trim());

console.log('=== HERO BUTTONS ===');
const heroBtns = html.match(/<a[^>]*class="[^"]*(?:bg-teal|bg-amber|border-slate)[^"]*"[^>]*>[\s\S]*?<\/a>/gi);
if (heroBtns) heroBtns.forEach(b => console.log(b.replace(/<[^>]+>/g, ' ').trim()));

console.log('=== MINI CARDS ===');
const miniCards = html.match(/<!-- Core Service Mini Card \d -->[\s\S]*?<\/div>\s*<\/div>/g) || html.match(/fa-solid fa-(?:fire|warehouse|door-open|screwdriver)[\s\S]*?<\/div>/g);
if (miniCards) console.log('Mini cards found:', miniCards.length);

console.log('=== STATS STRIP ===');
const statsMatch = html.match(/<section[^>]*id="stats"[^>]*>([\s\S]*?)<\/section>/i) || html.match(/<!-- STATS STRIP -->([\s\S]*?)<!--/i);
if (statsMatch) {
  const statItems = statsMatch[1].match(/<div[^>]*class="[^"]*stat-card[^"]*"[\s\S]*?<\/div>\s*<\/div>/gi) || statsMatch[1].match(/\d+\+[\s\S]*?<\/span>/gi);
  console.log('Stats snippet:', statsMatch[1].substring(0, 500));
}

console.log('=== SERVICE FILTER BUTTONS ===');
const filterBtns = html.match(/filterServices\('[^']+'\)[^>]*>([\s\S]*?)<\/button>/gi);
if (filterBtns) {
  filterBtns.forEach(b => console.log(b.replace(/<[^>]+>/g, ' ').trim()));
}

console.log('=== SERVICE CARDS (data-category) ===');
const cardRegex = /data-category="([^"]+)"[\s\S]*?<h3[^>]*>([\s\S]*?)<\/h3>[\s\S]*?href="([^"]+)"/g;
let m;
let count = 0;
while ((m = cardRegex.exec(html)) !== null) {
  count++;
  console.log(`${count}. Category: [${m[1]}] Title: ${m[2].replace(/<[^>]+>/g, '').trim()} Link: ${m[3]}`);
}
console.log('Total matched service cards:', count);

console.log('=== CTA BANNER ===');
const ctaMatch = html.match(/Direct Engineering Consultation Desk[\s\S]*?<\/section>/i);
if (ctaMatch) console.log(ctaMatch[0].substring(0, 300).replace(/<[^>]+>/g, ' '));

console.log('=== ABOUT SECTION ===');
const aboutMatch = html.match(/<!-- ABOUT SECTION -->([\s\S]*?)<!--/i) || html.match(/id="about"[\s\S]*?<\/section>/i);
if (aboutMatch) console.log(aboutMatch[0].substring(0, 400).replace(/<[^>]+>/g, ' '));

console.log('=== FOOTER ===');
const footerMatch = html.match(/<footer[\s\S]*?<\/footer>/i);
if (footerMatch) console.log(footerMatch[0].substring(0, 400).replace(/<[^>]+>/g, ' '));
