"""
LoT (language-of-thought) complexity for binary sequences.

Restricted, verified port of the 2-symbol case of Amalric/Romano's
"language of geometry" Haskell module, matching Planton et al. (2021,
PLoS Comp Biol) whose two primitives are:
    "+0"  = stay  in the same state
    "b"   = flip  to the other state
plus repetition (^n) and phase-flip repetition (<b> / <+0>).

Verified against two of Planton et al.'s published examples:
    (AB)^8   -> "0101010101010101"  -> complexity 6
    A^8 B^8  -> "0000000011111111" -> complexity 6
    AAAAAABBBBBB -> "000000111111"  -> complexity 6  (your example)
"""
import argparse
from functools import lru_cache
from math import floor, log10, comb, log2

INSTR_COST = 2          # fixed cost per primitive instruction


def digit_cost(m):
    """Cost of stating a repeat/phase count m as a decimal number."""
    return 1 + floor(log10(m)) if m >= 1 else 0

def stay(x):
    return x

def flip(x):
    return 1 - x

PRIMS = {"+0": stay, "b": flip}

def apply_elementwise(s, instr_name):
    """Apply an instruction to every character of a block string (used for
    phase-flip repetition: each new block is the elementwise transform of
    the previous block, not a fresh execution from a new start state)."""
    fn = PRIMS[instr_name]
    return "".join(str(fn(int(c))) for c in s)

def execute(prog, start):
    """
    Actually run a program from `start`, returning (output_str, end_state).
    This is the ground truth used to check candidate programs -- it is NOT
    safe to assume a repeated block reproduces the same string each time,
    because plain repetition ("rep") propagates state forward between
    repeats (matching the original exe semantics), which can make a block
    "ping-pong" rather than repeat verbatim.
    """
    state = start
    out = ""
    for op in prog:
        kind = op[0]
        if kind == "atom":
            state = PRIMS[op[1]](state)
            out += str(state)
        elif kind == "rep":
            sub, m = op[1], op[2]
            for _ in range(m):
                seg, state = execute(sub, state)
                out += seg
        elif kind == "rep_phase":
            sub, m, instr = op[1], op[2], op[3]
            seg, state = execute(sub, state)   # first block: real execution
            out += seg
            prev_block = seg
            for _ in range(m - 1):
                prev_block = apply_elementwise(prev_block, instr)
                out += prev_block
            state = int(out[-1])
    return out, state

@lru_cache(maxsize=None)
def min_progs(seq, start):
    """
    Return (best_cost, [list of minimal programs]) generating `seq`
    (a string of '0'/'1') starting from state `start` (0 or 1).

    A program is a list of ops, each one of:
        ("atom", "+0" | "b")
        ("rep", subprog, m)                    -- [subprog]^m
        ("rep_phase", subprog, m, instr_name)   -- [subprog]^m<instr_name>
    """
    if len(seq) == 1:
        target = int(seq)
        candidates = [[("atom", name)] for name, fn in PRIMS.items() if fn(start) == target]
        return INSTR_COST, candidates

    best_cost = None
    best_progs = []

    def consider(cost, prog):
        nonlocal best_cost, best_progs
        if best_cost is None or cost < best_cost:
            best_cost, best_progs = cost, [prog]
        elif cost == best_cost:
            best_progs.append(prog)

    n = len(seq)

    # 1) concatenation: split into two non-empty pieces
    for k in range(1, n):
        left, right = seq[:k], seq[k:]
        lcost, lprogs = min_progs(left, start)
        mid_state = int(left[-1])
        rcost, rprogs = min_progs(right, mid_state)
        for lp in lprogs:
            for rp in rprogs:
                consider(lcost + rcost, lp + rp)

    # 2) plain repetition: run the SAME block program m times, propagating
    #    state forward between repeats, and check the simulated output
    #    actually equals the target (do not assume verbatim repetition --
    #    state propagation can make a block "ping-pong" instead).
    for d in range(1, n):
        if n % d:
            continue
        m = n // d
        block_target = seq[:d]
        bcost, bprogs = min_progs(block_target, start)
        for bp in bprogs:
            candidate = ("rep", bp, m)
            simulated, _ = execute([candidate], start)
            if simulated == seq:
                consider(digit_cost(m) + bcost, [candidate])

    # 3) phase-flip repetition: execute the block once for real, then
    #    generate m-1 more copies by flipping every character of the
    #    previous copy (matches the original apply/:*: semantics)
    for d in range(1, n):
        if n % d:
            continue
        m = n // d
        block_target = seq[:d]
        bcost, bprogs = min_progs(block_target, start)
        for bp in bprogs:
            for instr_name in PRIMS:  # "+0" here is a degenerate no-op case
                candidate = ("rep_phase", bp, m, instr_name)
                simulated, _ = execute([candidate], start)
                if simulated == seq:
                    consider(digit_cost(m) + bcost + INSTR_COST, [candidate])

    return best_cost, best_progs


def lot_complexity(binary_seq):
    """binary_seq: a string of '0'/'1', e.g. '000000111111'."""
    start = int(binary_seq[0])
    cost, progs = min_progs(binary_seq, start)
    return cost, progs

def pretty(prog):
    """Render a program back into Planton-style notation, e.g. [[+0]^6]^2<b>."""
    parts = []
    for op in prog:
        if op[0] == "atom":
            parts.append(op[1])
        elif op[0] == "rep":
            parts.append(f"[{pretty(op[1])}]^{op[2]}")
        elif op[0] == "rep_phase":
            parts.append(f"[{pretty(op[1])}]^{op[2]}<{op[3]}>")
    return ",".join(parts)

##MML##

"""
Binomial (order-blind) MML for a binary sequence. This depends ONLY on sequence length n and symbol count h -- never on the
arrangement/order of symbols.

MsgLen = 1+ log2(n) + log2(C(n-1,h))
"""

def markov_mml(binary_seq):
    """binary_seq: a string of '0'/'1'. Returns total bits."""
    n = len(binary_seq)
    h = 0
    for i in range(1, len(binary_seq)):
        if binary_seq[i] != binary_seq[i-1]:
            h += 1
    model_cost = 1+ log2(n)          # stating which of the n possible switches
    data_cost = log2(comb(n-1, h))      # stating which of the C(n-1,h) switch arrangements occurred
    return model_cost + data_cost, model_cost, data_cost

##Computation##

def score(seq):
    seq = seq.strip()
    lot_cost, lot_progs = lot_complexity(seq)
    mml_total, model_cost, data_cost = markov_mml(seq)
    return {
        "sequence": seq,
        "n0": seq.count("0"),
        "n1": seq.count("1"),
        "lot_chunk_complexity": lot_cost,
        "lot_program": pretty(lot_progs[0]),
        "markov_mml": round(mml_total, 2),
    }

def print_row(r):
    print(f"{r['sequence']:16s}  n0={r['n0']:<3d} n1={r['n1']:<3d} "
          f"LoT={r['lot_chunk_complexity']:<4d} MML={r['markov_mml']:<7.2f} "
          f"program={r['lot_program']}")
 
 
if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Score binary sequences: LoT-chunk complexity + markov MML")
    parser.add_argument("sequences", nargs="*", help="one or more binary strings, e.g. 000000111111")
    parser.add_argument("--file", help="path to a text file with one sequence per line")
    args = parser.parse_args()
 
    seqs = list(args.sequences)
    if args.file:
        with open(args.file) as f:
            seqs += [line.strip() for line in f if line.strip()]
 
    if not seqs:
        parser.print_help()
    else:
        for s in seqs:
            print_row(score(s))
