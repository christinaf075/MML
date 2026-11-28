"""
Boolean Concept (BC) complexity calculator.

Finds the TRUE minimum-literal DNF (not just minimum-term) for a sequence
of up/down trials, by enumerating prime implicants (Quine-McCluskey) and
doing an exhaustive minimum-cost cover search over them. Supports don't-cares
for positions you haven't defined (e.g. trials beyond the ones actually shown).

Usage: edit the three lines under "EDIT PER SEQUENCE" below, then run:
    python3 sequences.py
"""

from itertools import combinations


def to_bits(n):
    """Position index -> (b0,b1,b2,b3) tuple. b0 = leftmost/MSB, b3 = rightmost/LSB."""
    return tuple((n >> (3 - i)) & 1 for i in range(4))


def implicant_covers(imp, bits):
    return all(i == '-' or i == m for i, m in zip(imp, bits))


def literal_count(imp):
    return sum(1 for v in imp if v != '-')


def combine(a, b):
    diff = [i for i in range(4) if a[i] != b[i]]
    if len(diff) == 1 and a[diff[0]] != '-' and b[diff[0]] != '-':
        new = list(a)
        new[diff[0]] = '-'
        return tuple(new)
    return None


def qm_prime_implicants(ones, dontcares):
    terms = set(to_bits(m) for m in ones) | set(to_bits(m) for m in dontcares)
    prime = set()
    while True:
        used, new_terms = set(), set()
        terms_list = list(terms)
        for a, b in combinations(terms_list, 2):
            c = combine(a, b)
            if c is not None:
                new_terms.add(c)
                used.add(a)
                used.add(b)
        prime |= (terms - used)
        if not new_terms:
            break
        terms = new_terms
    return prime


def exact_min_literal_cover(ones, dontcares):
    """Returns (list_of_implicants, total_literal_count) for the TRUE minimum solution."""
    prime = qm_prime_implicants(ones, dontcares)
    one_bits = [to_bits(m) for m in ones]
    coverage = {imp: set(i for i, mb in enumerate(one_bits) if implicant_covers(imp, mb))
                for imp in prime}
    prime = [imp for imp in prime if coverage[imp]]
    full = set(range(len(one_bits)))
    prime_sorted = sorted(prime, key=literal_count)

    best = {'cost': None, 'sol': None}

    def search(idx, covered, chosen, cost):
        if best['cost'] is not None and cost >= best['cost']:
            return
        if covered == full:
            best['cost'], best['sol'] = cost, list(chosen)
            return
        if idx == len(prime_sorted):
            return
        imp = prime_sorted[idx]
        new_cov = covered | coverage[imp]
        if new_cov != covered:
            chosen.append(imp)
            search(idx + 1, new_cov, chosen, cost + literal_count(imp))
            chosen.pop()
        search(idx + 1, covered, chosen, cost)

    search(0, set(), [], 0)
    return best['sol'], best['cost']


def fmt(imp, names=('b0', 'b1', 'b2', 'b3')):
    parts = []
    for v, n in zip(imp, names):
        if v == 1:
            parts.append(n)
        elif v == 0:
            parts.append('~' + n)
    return '(' + ' & '.join(parts) + ')'


def run(up_positions, dontcare_positions, label=""):
    sol, cost = exact_min_literal_cover(up_positions, dontcare_positions)
    print(label)
    print("  up positions :", sorted(up_positions))
    print("  don't-cares  :", sorted(dontcare_positions))
    print("  minimal DNF  :", ' | '.join(fmt(t) for t in sol))
    print("  literal count (BC):", cost)
    print()
    return sol, cost


if __name__ == "__main__":
    # ---- EDIT PER SEQUENCE ----
    up_positions = [0,3,6,8,10]     # e.g. Sequence 1, positions 0-11 that are "up"
    dontcare_positions = [12, 13, 14, 15]         # untested positions -> don't-care
    label = "Sequence B - UDDUDDUDUDUD"
    # ----------------------------

    run(up_positions, dontcare_positions, label)
