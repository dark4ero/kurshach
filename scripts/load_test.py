import concurrent.futures, sys, time, urllib.request

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
DURATION = int(sys.argv[2]) if len(sys.argv) > 2 else 300
USERS = int(sys.argv[3]) if len(sys.argv) > 3 else 20
URLS = [
    "/portfolio.php",
    "/portfolio.php?category=%D0%A1%D0%B2%D0%B0%D0%B4%D1%8C%D0%B1%D1%8B",
    "/portfolio.php?q=%D0%BF%D0%BE%D1%80%D1%82%D1%80%D0%B5%D1%82&page=2",
    "/work.php?id=1",
    "/services.php",
    "/blog.php",
]

end_at = time.time() + DURATION
def worker(wid):
    times, errs = [], 0
    i = wid
    while time.time() < end_at:
        u = BASE + URLS[i % len(URLS)]
        i += 1
        t0 = time.perf_counter()
        try:
            with urllib.request.urlopen(u, timeout=10) as r:
                r.read()
                if r.status != 200:
                    errs += 1
        except Exception:
            errs += 1
        times.append(time.perf_counter() - t0)
    return times, errs

all_times, total_errs = [], 0
with concurrent.futures.ThreadPoolExecutor(max_workers=USERS) as ex:
    for t, e in ex.map(worker, range(USERS)):
        all_times.extend(t)
        total_errs += e

all_times.sort()
n = len(all_times)
p50 = all_times[int(n * 0.50)] * 1000 if n else 0
p95 = all_times[int(n * 0.95)] * 1000 if n else 0
p99 = all_times[int(n * 0.99)] * 1000 if n else 0
print(f"Requests: {n}, Errors: {total_errs}, RPS: {n/DURATION:.1f}, p50: {p50:.1f}ms, p95: {p95:.1f}ms, p99: {p99:.1f}ms")
