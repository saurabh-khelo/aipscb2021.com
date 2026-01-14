"document" in self && ("classList" in document.createElement("_") ? function() {
        "use strict";
        var t = document.createElement("_");
        if (t.classList.add("c1", "c2"), !t.classList.contains("c2")) {
            var e = function(t) {
                var e = DOMTokenList.prototype[t];
                DOMTokenList.prototype[t] = function(t) {
                    var i, o = arguments.length;
                    for (i = 0; i < o; i++) t = arguments[i], e.call(this, t)
                }
            };
            e("add"), e("remove")
        }
        if (t.classList.toggle("c3", !1), t.classList.contains("c3")) {
            var i = DOMTokenList.prototype.toggle;
            DOMTokenList.prototype.toggle = function(t, e) {
                return 1 in arguments && !this.contains(t) == !e ? e : i.call(this, t)
            }
        }
        t = null
    }() : function(t) {
        "use strict";
        if ("Element" in t) {
            var e = t.Element.prototype,
                i = Object,
                o = String.prototype.trim || function() {
                    return this.replace(/^\s+|\s+$/g, "")
                },
                s = Array.prototype.indexOf || function(t) {
                    for (var e = 0, i = this.length; e < i; e++)
                        if (e in this && this[e] === t) return e;
                    return -1
                },
                n = function(t, e) {
                    this.name = t, this.code = DOMException[t], this.message = e
                },
                r = function(t, e) {
                    if ("" === e) throw new n("SYNTAX_ERR", "An invalid or illegal string was specified");
                    if (/\s/.test(e)) throw new n("INVALID_CHARACTER_ERR", "String contains an invalid character");
                    return s.call(t, e)
                },
                a = function(t) {
                    for (var e = o.call(t.getAttribute("class") || ""), i = e ? e.split(/\s+/) : [], s = 0, n = i.length; s < n; s++) this.push(i[s]);
                    this._updateClassName = function() {
                        t.setAttribute("class", this.toString())
                    }
                },
                c = a.prototype = [],
                l = function() {
                    return new a(this)
                };
            if (n.prototype = Error.prototype, c.item = function(t) {
                    return this[t] || null
                }, c.contains = function(t) {
                    return t += "", -1 !== r(this, t)
                }, c.add = function() {
                    var t, e = arguments,
                        i = 0,
                        o = e.length,
                        s = !1;
                    do {
                        t = e[i] + "", -1 === r(this, t) && (this.push(t), s = !0)
                    } while (++i < o);
                    s && this._updateClassName()
                }, c.remove = function() {
                    var t, e, i = arguments,
                        o = 0,
                        s = i.length,
                        n = !1;
                    do {
                        for (t = i[o] + "", e = r(this, t); - 1 !== e;) this.splice(e, 1), n = !0, e = r(this, t)
                    } while (++o < s);
                    n && this._updateClassName()
                }, c.toggle = function(t, e) {
                    t += "";
                    var i = this.contains(t),
                        o = i ? !0 !== e && "remove" : !1 !== e && "add";
                    return o && this[o](t), !0 === e || !1 === e ? e : !i
                }, c.toString = function() {
                    return this.join(" ")
                }, i.defineProperty) {
                var u = {
                    get: l,
                    enumerable: !0,
                    configurable: !0
                };
                try {
                    i.defineProperty(e, "classList", u)
                } catch (t) {
                    -2146823252 === t.number && (u.enumerable = !1, i.defineProperty(e, "classList", u))
                }
            } else i.prototype.__defineGetter__ && e.__defineGetter__("classList", l)
        }
    }(self)),
    function() {
        function t(t, e, i) {
            if (t)
                if (t.classList) t.classList[i ? "add" : "remove"](e);
                else {
                    var o = (" " + t.className + " ").replace(/\s+/g, " ").replace(" " + e + " ", "");
                    t.className = o + (i ? " " + e : "")
                }
        }

        function e(e, i) {
            if (e in n && (i || e !== r) && (r.length || e !== n.video)) {
                switch (e) {
                    case n.video:
                    o.source({
                        type: "video",
                        // title: "View From A Blue Moon",
                        /*sources: [{
                            src: "https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.mp4",
                            type: "video/mp4"
                        }, {
                            src: "https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.webm",
                            type: "video/webm"
                        }],*/
                        // poster: "https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg",
                    });
                }
                r = e;
                for (var a = s.length - 1; a >= 0; a--) t(s[a].parentElement, "active", !1);
                t(document.querySelector('[data-source="' + e + '"]').parentElement, "active", !0)
            }
        }

        var controls = ["<div class='plyr__controls'>",
            "<div class='plyr__progress'>",
                "<div class='plyr__time lfrplyrTime'>",
                    "<span class='plyr__sr-only'>' + C.i18n.currentTime + '</span>",
                    "<span class='plyr__time--current'>00:00</span>",
                "</div>",
                "<div class='plyr__time rgtplyrTime'>",
                    "<span class='plyr__sr-only'>' + C.i18n.duration + '</span>",
                    "<span class='plyr__time--duration'>00:00</span>",
                "</div>",
                "<label for='seek{id}' class='plyr__sr-only'>Seek</label>",
                "<input id='seek{id}' class='plyr__progress--seek' type='range' min='0' max='100' step='0.5' value='0' data-plyr='seek'>",
                "<progress class='plyr__progress--played' max='100' value='0'>",
                    "<span>0</span>% played",
                "</progress>",
                "<progress class='plyr__progress--buffer' max='100' value='0'>",
                    "<span>0</span>% buffered",
                "</progress>",
            "</div>",
            "<span class='plyr__controls--left'>",
                "<button type='button' data-plyr='restart'>",
                    "<svg><use xlink:href='#icon-restart'></use></svg>",
                    "<span class='plyr__sr-only'>Restart</span>",
                "</button>",
                "<button type='button' data-plyr='rewind'>",
                    "<svg><use xlink:href='#icon-rewind'></use></svg>",
                    "<span class='plyr__sr-only'>Rewind {seektime} secs</span>",
                "</button>",
                "<button type='button' data-plyr='play'>",
                    "<svg><use xlink:href='#icon-play'></use></svg>",
                    "<span class='plyr__sr-only'>Play</span>",
                "</button>",
                "<button type='button' data-plyr='pause'>",
                    "<svg><use xlink:href='#icon-pause'></use></svg>",
                    "<span class='plyr__sr-only'>Pause</span>",
                "</button>",
                "<button type='button' data-plyr='fast-forward'>",
                    "<svg><use xlink:href='#icon-fast-forward'></use></svg>",
                    "<span class='plyr__sr-only'>Forward {seektime} secs</span>",
                "</button>",
            "</span>",
            "<span class='plyr__controls--right'>",
                "<a class='dwnldMdlVideo' href='assets/lagames/videos/main-video.mp4' title='Click to download this video'>",
                    "<img src='assets/svg/download.svg' />",
                "</a>",
                "<button type='button' data-plyr='mute'>",
                    "<svg class='icon--muted'><use xlink:href='#icon-muted'></use></svg>",
                    "<svg><use xlink:href='#icon-volume'></use></svg>",
                    "<span class='plyr__sr-only'>Toggle Mute</span>",
                "</button>",
                "<label for='volume{id}' class='plyr__sr-only'>Volume</label>",
                "<input id='volume{id}' class='plyr__volume' type='range' min='0' max='10' value='5' data-plyr='volume'>",
                "<button type='button' data-plyr='captions'>",
                    "<svg class='icon--captions-on'><use xlink:href='#icon-captions-on'></use></svg>",
                    "<svg><use xlink:href='#icon-captions-off'></use></svg>",
                    "<span class='plyr__sr-only'>Toggle Captions</span>",
                "</button>",
                "<button type='button' data-plyr='fullscreen'>",
                    "<svg class='icon--exit-fullscreen'><use xlink:href='#icon-exit-fullscreen'></use></svg>",
                    "<svg><use xlink:href='#icon-enter-fullscreen'></use></svg>",
                    "<span class='plyr__sr-only'>Toggle Fullscreen</span>",
                "</button>",
            "</span>",
        "</div>"].join("\n");

        plyr.setup('.jsPlayer',{
            debug: !0,
            html: controls,
            tooltips: !0,
            iconUrl: $path + "assets/svg/plyr.svg"
        });
    }()