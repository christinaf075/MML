"""
Builds complexity_table.js: LoT, BC and MML complexity for ALL 2^12 = 4096 possible 12-item up/down windows,
using the functions in sequences.py (BC) and twocomp.py (LoT, MML). 

Coding: each window is a 12-character string of '0'/'1', first triangle shown = first character, '1' = UP triangle.
"""
import json
from sequences import exact_min_literal_cover
from twocomp import lot_complexity, markov_mml

N = 12
UP_CHAR = '1'
DONT_CARES = [12, 13, 14, 15]   # same don't-cares as sequences.py (positions beyond the 12 shown)

lot, bc, mml = [], [], []
for idx in range(2 ** N):
    s = format(idx, '0{}b'.format(N))          # first character = first triangle shown
    lot.append(lot_complexity(s)[0])
    up_positions = [i for i, c in enumerate(s) if c == UP_CHAR]
    bc.append(exact_min_literal_cover(up_positions, DONT_CARES)[1])
    mml.append(round(markov_mml(s)[0], 2))

with open('complexity_table.js', 'w') as f:
    f.write('// Index = the 12 shown triangles read as a binary number (first triangle = highest bit, up = 1).\n')
    f.write('const COMPLEXITY = ' + json.dumps({'lot': lot, 'bc': bc, 'mml': mml}, separators=(',', ':')) + ';\n')
print("wrote complexity_table.js with", len(lot), "entries")
