import re
from bs4 import BeautifulSoup

with open('metalplus-motion-autoplay-video.html', 'r', encoding='utf-8', errors='ignore') as f:
    html = f.read()

soup = BeautifulSoup(html, 'html.parser')

print("--- TOP BAR ---")
topbar = soup.find('div', class_=re.compile(r'bg-gradient-to-r from-slate-950'))
if topbar:
    print(topbar.get_text(separator=' | ', strip=True)[:400])

print("--- HEADER NAV ---")
nav = soup.find('nav')
if nav:
    links = [(a.get_text(strip=True), a.get('href')) for a in nav.find_all('a')]
    print(links)

print("--- HERO SECTION ---")
hero = soup.find('section', id=re.compile(r'hero', re.I)) or soup.find('div', class_=re.compile(r'relative min-h-screen|hero', re.I))
# let's look for video tag
video = soup.find('video')
if video:
    print("Video sources:", [s.get('src') for s in video.find_all('source')] or video.get('src'))

h1 = soup.find('h1')
if h1:
    print("Hero H1 HTML:", str(h1)[:300])

print("--- STATS SECTION ---")
# find numbers with +
stats = soup.find_all(string=re.compile(r'\d+\+'))
print("Stats strings found:", [s.strip() for s in stats[:10]])

print("--- SERVICES SECTION CARDS ---")
cards = soup.find_all('div', attrs={'data-category': True})
print(f"Total service cards with data-category ({len(cards)}):")
for c in cards:
    cat = c.get('data-category')
    title = c.find('h3') or c.find('h4')
    title_text = title.get_text(strip=True) if title else "NO TITLE"
    read_more = c.find('a', string=re.compile(r'Read More|Details', re.I))
    href = read_more.get('href') if read_more else "NO HREF"
    print(f" - [{cat}] {title_text} -> href: {href}")

print("--- MARQUEE TAGS ---")
marquee = soup.find('div', class_=re.compile(r'marquee|animate-marquee', re.I))
if marquee:
    print("Marquee text:", marquee.get_text(separator=' • ', strip=True)[:300])
