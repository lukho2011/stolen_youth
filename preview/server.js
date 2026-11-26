/**
 * Minimal static server for the Stolen Youth theme preview.
 *
 * Serves the repository root so preview/index.html can load the real
 * theme stylesheet and script at their WordPress paths.
 *
 * Usage: node preview/server.js  →  http://localhost:4173
 */
const http = require( 'http' );
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.resolve( __dirname, '..' );
const port = Number( process.env.PORT || 4173 );

const types = {
	'.html': 'text/html; charset=utf-8',
	'.css': 'text/css; charset=utf-8',
	'.js': 'text/javascript; charset=utf-8',
	'.json': 'application/json; charset=utf-8',
	'.svg': 'image/svg+xml',
	'.png': 'image/png',
	'.jpg': 'image/jpeg',
	'.jpeg': 'image/jpeg',
	'.webp': 'image/webp',
	'.ico': 'image/x-icon',
};

const notBuilt = ( urlPath ) => `<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Not built yet — Stolen Youth</title>
<link rel="stylesheet" href="/wp-content/themes/stolen-youth/style.css">
</head><body>
<header class="sy-header"><div class="sy-container sy-header__inner">
<a class="sy-wordmark" href="/">Stolen <span>Youth</span></a>
</div></header>
<main class="sy-container sy-entry">
<h1 class="sy-entry__title">Not built yet</h1>
<p class="sy-notice">Static preview only. <code>${urlPath}</code> is a WordPress template that has not been scaffolded yet.</p>
<a class="sy-btn" href="/">Back to the homepage</a>
</main></body></html>`;

http
	.createServer( ( req, res ) => {
		let urlPath = decodeURIComponent( req.url.split( '?' )[0] );

		if ( '/' === urlPath ) {
			urlPath = '/preview/index.html';
		}

		const filePath = path.join( root, urlPath );

		if ( ! filePath.startsWith( root ) ) {
			res.writeHead( 403, { 'Content-Type': 'text/plain; charset=utf-8' } );
			res.end( 'Forbidden' );
			return;
		}

		fs.readFile( filePath, ( err, data ) => {
			if ( err ) {
				const looksLikePage = ! path.extname( urlPath );

				res.writeHead( 404, {
					'Content-Type': looksLikePage
						? 'text/html; charset=utf-8'
						: 'text/plain; charset=utf-8',
				} );
				res.end( looksLikePage ? notBuilt( urlPath ) : 'Not found: ' + urlPath );
				return;
			}

			res.writeHead( 200, {
				'Content-Type': types[ path.extname( filePath ).toLowerCase() ] || 'application/octet-stream',
				'Cache-Control': 'no-store',
			} );
			res.end( data );
		} );
	} )
	.listen( port, () => {
		console.log( 'Stolen Youth preview: http://localhost:' + port );
	} );
