#!/usr/bin/env python3
"""
Build the two small geo data files behind the ZIP-code filter on /rotations.

  assets/geo/us-zip-centroids.json   {"77030": [29.71, -95.4], ...}
      Every US ZIP Code Tabulation Area -> lat/lng. Loaded in the browser only
      when a visitor types a ZIP, so the ZIP never leaves their device.

  data/rotation-city-coords.json     {"mcallen|texas": [26.22, -98.24], ...}
      Lat/lng for each city that has a rotation, keyed "city|state-slug" exactly
      as data/rotations.php delivers them. The rotation feed has no street
      address or ZIP, so distance is measured to the city centre (good to a few
      miles, which is all the radius filter claims).

Both come from the US Census Bureau Gazetteer files (public domain):
  https://www2.census.gov/geo/docs/maps-data/data/gazetteer/2023_Gazetteer/
    2023_Gaz_zcta_national.zip
    2023_Gaz_place_national.zip
    2023_Gaz_cousubs_national.zip   (optional: township fallback, e.g. New Jersey)

Re-run whenever the CRM adds a rotation in a city the report lists as MISSING.
Cards for cities with no coordinates simply drop out of distance results.

Usage (run from the repo root; pass downloaded files as arguments):
  python -I tools/build-geo-data.py ZCTA.zip PLACES.zip COUSUBS.zip-or-- \
      ROTATIONS.json [MORE_ROTATIONS.json ...]
"""
import json
import re
import sys
import zipfile
from pathlib import Path

STATES = {
    'alabama': 'AL', 'alaska': 'AK', 'arizona': 'AZ', 'arkansas': 'AR', 'california': 'CA',
    'colorado': 'CO', 'connecticut': 'CT', 'delaware': 'DE', 'district-of-columbia': 'DC',
    'florida': 'FL', 'georgia': 'GA', 'hawaii': 'HI', 'idaho': 'ID', 'illinois': 'IL',
    'indiana': 'IN', 'iowa': 'IA', 'kansas': 'KS', 'kentucky': 'KY', 'louisiana': 'LA',
    'maine': 'ME', 'maryland': 'MD', 'massachusetts': 'MA', 'michigan': 'MI', 'minnesota': 'MN',
    'mississippi': 'MS', 'missouri': 'MO', 'montana': 'MT', 'nebraska': 'NE', 'nevada': 'NV',
    'new-hampshire': 'NH', 'new-jersey': 'NJ', 'new-mexico': 'NM', 'new-york': 'NY',
    'north-carolina': 'NC', 'north-dakota': 'ND', 'ohio': 'OH', 'oklahoma': 'OK', 'oregon': 'OR',
    'pennsylvania': 'PA', 'rhode-island': 'RI', 'south-carolina': 'SC', 'south-dakota': 'SD',
    'tennessee': 'TN', 'texas': 'TX', 'utah': 'UT', 'vermont': 'VT', 'virginia': 'VA',
    'washington': 'WA', 'west-virginia': 'WV', 'wisconsin': 'WI', 'wyoming': 'WY',
    # Legacy slug that appears in the committed snapshot only.
    'south-texas': 'TX',
}

# CRM spellings that don't match the Census name. Better fixed at the source in
# the CRM; listed here so distance still works until then.
CITY_ALIASES = {
    'middle town': 'middletown',
}

SUFFIX = re.compile(
    r'\s+(city and borough|urban county|municipality|township|borough|village|town|city|CDP)$', re.I)


def norm(name):
    name = name.strip().lower().replace('.', '').replace('saint ', 'st ')
    name = CITY_ALIASES.get(name, name)
    prev = None
    while prev != name:
        prev = name
        name = SUFFIX.sub('', name).strip()
    return re.sub(r'\s+', ' ', name)


def read_gazetteer(zip_path):
    """Yield dict rows from the single tab-separated .txt inside a Census zip."""
    with zipfile.ZipFile(zip_path) as z:
        member = next(n for n in z.namelist() if n.lower().endswith('.txt'))
        raw = z.read(member).decode('utf-8', 'replace').splitlines()
    header = [h.strip() for h in raw[0].split('\t')]
    for line in raw[1:]:
        cols = [c.strip() for c in line.split('\t')]
        if len(cols) == len(header):
            yield dict(zip(header, cols))


def main(argv):
    if len(argv) < 5:
        sys.exit(__doc__)
    zcta_zip, places_zip, cousubs_zip = argv[0], argv[1], argv[2]
    rotation_files = argv[3:]
    root = Path(__file__).resolve().parent.parent

    # --- ZIP centroids -------------------------------------------------------
    zips = {}
    for r in read_gazetteer(zcta_zip):
        zips[r['GEOID']] = [round(float(r['INTPTLAT']), 2), round(float(r['INTPTLONG']), 2)]
    out_zip = root / 'assets' / 'geo' / 'us-zip-centroids.json'
    out_zip.parent.mkdir(parents=True, exist_ok=True)
    out_zip.write_text(json.dumps(zips, separators=(',', ':'), sort_keys=True), encoding='utf-8')
    print('ZIPs written: %d -> %s (%d KB)' % (len(zips), out_zip.relative_to(root), out_zip.stat().st_size // 1024))

    # --- City lookup: places first, county subdivisions as a fallback ---------
    def build_index(path, rank):
        idx = {}
        for r in read_gazetteer(path):
            key = (r['USPS'], norm(r['NAME']))
            cand = (rank(r), float(r.get('ALAND') or 0), float(r['INTPTLAT']), float(r['INTPTLONG']))
            if key not in idx or cand[:2] > idx[key][:2]:
                idx[key] = cand
        return idx

    # Prefer real cities/towns over CDPs; among equals take the largest area.
    places = build_index(places_zip, lambda r: 0 if r['LSAD'] == '57' else 1)
    cousubs = {}
    if cousubs_zip != '--':
        cousubs = build_index(cousubs_zip, lambda r: 1)

    # --- Rotation cities ------------------------------------------------------
    wanted = {}
    for f in rotation_files:
        for rot in json.loads(Path(f).read_text(encoding='utf-8'))['rotations']:
            city = str(rot.get('city') or '').strip()
            slug = str(rot.get('state_value') or '').strip().lower()
            if city and slug:
                wanted[(city.lower(), slug)] = city

    coords, missing = {}, []
    for (city_l, slug), city in sorted(wanted.items()):
        usps = STATES.get(slug)
        hit = None
        if usps:
            hit = places.get((usps, norm(city))) or cousubs.get((usps, norm(city)))
        if hit:
            coords['%s|%s' % (city_l, slug)] = [round(hit[2], 2), round(hit[3], 2)]
        else:
            missing.append('%s, %s' % (city, slug))

    out_city = root / 'data' / 'rotation-city-coords.json'
    out_city.write_text(json.dumps(coords, indent=1, sort_keys=True), encoding='utf-8')
    print('Rotation cities matched: %d of %d -> %s' % (len(coords), len(wanted), out_city.relative_to(root)))
    if missing:
        print('MISSING (add to the script or fix the city name in the CRM):')
        for m in missing:
            print('  -', m)


if __name__ == '__main__':
    main(sys.argv[1:])
