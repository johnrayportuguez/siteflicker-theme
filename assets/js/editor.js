/* SiteFlicker editor helpers: robot inserter items, project details panel, tidy styles. No build step. */
(function (wp, SF) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	var ROBOTS = [
		['flick', 'Flick', 'Flick, the SiteFlicker terminal robot', '$ hello, world|$ hire --me ✓|$ whoami → John Ray'],
		['byte', 'Byte', 'Byte, the WordPress coding robot', 'compiling…|✓ build passed|theme.json loaded'],
		['cartie', 'Cartie', 'Cartie, the e-commerce cart robot', '+1 website added|checkout ready ✓|WooCommerce ✓'],
		['pulse', 'Pulse', 'Pulse, the healthcare capsule robot', 'vitals: 100% uptime|♥ site is healthy|all systems normal'],
		['spark', 'Spark', 'Spark, the AI orb robot', 'thinking…|✦ idea generated|built with AI ✓'],
		['scout', 'Scout', 'Scout, the SEO magnifier robot', 'scanning SERPs…|rank #1 found|PageSpeed 98 ✓'],
		['archie', 'Archie', 'Archie, the career archivist robot', '11+ years on file|resume.pdf ready|Nexcess · BuddyBoss'],
		['ping', 'Ping', 'Ping, the messenger drone robot', 'message sent ✉|reply in a few hours|ping 12ms ✓'],
		['glitch', 'Glitch', 'Glitch, the broken 404 robot', 'reassembling…|fixed! cd ~/home|404 → 200 ✓']
	];

	wp.domReady(function () {
		ROBOTS.forEach(function (r) {
			wp.blocks.registerBlockVariation('core/image', {
				name: 'sf-robot-' + r[0],
				title: __('Robot: ', 'siteflicker') + r[1],
				description: __('Interactive animated robot. Speech lines are the caption, separated by |', 'siteflicker'),
				category: 'media',
				keywords: ['robot', 'bot', 'mascot', 'siteflicker', r[0]],
				icon: 'smiley',
				scope: ['inserter'],
				attributes: { url: SF.bots + r[0] + '.svg', alt: r[2], caption: r[3], className: 'is-style-robot', width: '220px' },
				isActive: function (attrs) { return !!(attrs.url && attrs.url.indexOf('/assets/bots/' + r[0] + '.svg') > -1); }
			});
		});
		// Keep the Button styles list short and on-brand.
		['outline', 'fill'].forEach(function (s) { try { wp.blocks.unregisterBlockStyle('core/button', s); } catch (e) {} });
		['rounded'].forEach(function (s) { try { wp.blocks.unregisterBlockStyle('core/image', s); } catch (e) {} });
		['dots', 'wide'].forEach(function (s) { try { wp.blocks.unregisterBlockStyle('core/separator', s); } catch (e) {} });
		['plain'].forEach(function (s) { try { wp.blocks.unregisterBlockStyle('core/quote', s); } catch (e) {} });
	});

	// Project details panel (Projects only).
	var PluginPanel = (wp.editor && wp.editor.PluginDocumentSettingPanel) || (wp.editPost && wp.editPost.PluginDocumentSettingPanel);
	if (!PluginPanel || !wp.plugins) { return; }
	var FIELDS = [
		['sf_client', __('Client', 'siteflicker'), 'ManilaMed'],
		['sf_industry', __('Industry', 'siteflicker'), 'Healthcare'],
		['sf_year', __('Year', 'siteflicker'), '2024'],
		['sf_stack', __('Stack', 'siteflicker'), 'WordPress · PHP · JS'],
		['sf_live_url', __('Live URL', 'siteflicker'), 'https://example.com']
	];
	function Panel() {
		var type = wp.data.useSelect(function (s) { return s('core/editor').getCurrentPostType(); }, []);
		var meta = wp.data.useSelect(function (s) { return s('core/editor').getEditedPostAttribute('meta') || {}; }, []);
		var edit = wp.data.useDispatch('core/editor').editPost;
		if (type !== 'project') { return null; }
		return el(PluginPanel, { name: 'sf-project-details', title: __('Project details', 'siteflicker'), initialOpen: true },
			FIELDS.map(function (f) {
				return el(wp.components.TextControl, {
					key: f[0], label: f[1], placeholder: f[2], value: meta[f[0]] || '', __nextHasNoMarginBottom: true,
					type: f[0] === 'sf_live_url' ? 'url' : 'text',
					onChange: function (v) { var o = {}; o[f[0]] = v; edit({ meta: o }); }
				});
			})
		);
	}
	wp.plugins.registerPlugin('sf-project-details', { render: Panel, icon: 'portfolio' });
})(window.wp, window.SF || { bots: '' });
