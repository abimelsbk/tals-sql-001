# TALS · TapGlobe Academy Labs · Course 1: SQL Injection Lab

A hands-on lab for the free **SQL Injection** course. It runs a fake shopping website called **CyberKart** on your own laptop. Every lab is one feature of CyberKart with a different SQL injection bug, and every lab number matches a lesson in the video course.

> ⚠️ **This app is vulnerable on purpose.** Run it only on your own computer. Never put it on a public server or a shared network. Only test systems you own or have written permission to test.

---

## What you need

- **Docker Desktop** (Windows / macOS) or **Docker Engine + Compose** (Linux)
- About 1 GB of free disk space
- A browser. Optional: **Burp Suite Community** and **sqlmap** (used in Modules 5 and 6)

## Start the lab

```bash
# 1. Download this lab (or click Code → Download ZIP on GitHub and unzip it)
git clone https://github.com/abimelsbk/tals-sql-001.git
cd tals-sql-001

# 2. Start it (the first run downloads MySQL and PHP, takes a few minutes)
docker compose up -d --build

# 3. Open the lab in your browser
http://127.0.0.1:8000
```

Then open **Lab 1.1 Setup Check**. If every row is green, you are ready.

## Everyday commands

| What | Command |
|---|---|
| Start | `docker compose up -d` |
| Stop | `docker compose down` |
| Reset everything (fresh database) | `docker compose down -v && docker compose up -d --build` |
| See logs | `docker compose logs -f` |

## Course map

| Module | Lesson | Lab | Technique |
|---|---|---|---|
| 1. Introduction & Lab Setup | 1.1 | Lab Setup Check | Setup |
| 2. SQL Basics for Hackers | 2.1 | SQL Playground | Learn SQL |
| 3. Finding SQLi & First Exploit | 3.1 | Customer Login | Authentication bypass |
| 4. In-Band SQLi | 4.1 | Product Search | UNION-based |
| | 4.2 | Stock Checker | Error-based |
| 5. Blind SQLi | 5.1 | Order Tracking | Boolean-based blind |
| | 5.2 | Newsletter Signup | Time-based blind |
| 6. Automating with sqlmap | 6.1 | Reviews API | sqlmap |
| 7. Advanced SQLi | 7.1 | News Articles | WAF / filter bypass |
| | 7.2 | My Account | Second-order |
| 8. Defence | 8.1 | Fix and Retest | Patched mode |
| 9. Final Challenge | 9.1 | Coupon Checker | Everything |

## How the lab works

- **💥 Vulnerable / 🛡️ Patched** (top right): switch between the broken code and the fixed code. Module 8 uses this.
- **Query view**: shows the exact SQL that reaches the database. Turn it off for a harder challenge.
- Each lab shows hints, the vulnerable code, the patched code, and a box to submit the flag.
- Each lab has **its own database and its own read-only MySQL user**. Solving one lab never gives away the flag of another lab.

## Using Burp Suite and sqlmap

- The lab runs on port **8000**, so Burp can keep its default proxy port **8080**.
- The lab listens on `127.0.0.1` only. Run Burp and sqlmap **on the same machine** as the lab.
- If you use a Kali VM, install Docker inside Kali and run the lab there.
- sqlmap: `pip install sqlmap`, or use the one in Kali.

## Troubleshooting

| Problem | Fix |
|---|---|
| Page does not open | Run `docker compose ps`. Both `db` and `web` should be running. Wait 30 seconds after the first start. |
| Lab 1.1 shows red rows | MySQL is still loading. Wait and refresh. If it stays red, reset the lab. |
| "port is already allocated" | Something else uses port 8000. Change `127.0.0.1:8000:80` to `127.0.0.1:8001:80` in `docker-compose.yml`. |
| My progress is gone | Progress is kept in your browser session. Closing the browser clears it. Your flags still work. |
| I broke something | Reset: `docker compose down -v && docker compose up -d --build` |

## Folder layout

```
tals-sql-001/
├── docker-compose.yml     # starts MySQL + the PHP web app
├── db/init.sql            # all lab databases, data, flags and users
├── web/Dockerfile
├── web/src/               # the CyberKart app (one file per lab: lab-4-1.php = Lesson 4.1)
│   ├── lib.php            # course map (modules, lessons) and shared helpers
│   └── api/reviews.php    # Lab 6.1 API target
└── instructor/            # solutions (remove this folder before you publish for students)
```

---

Made by **Abimel S B Kulumala** ([@abimelsbk](https://instagram.com/abimelsbk)). Free for learning. Use these skills only on systems you own or have permission to test.
