import React from 'react'

function Header() {
  return (
    <>
     <nav className="navbar navbar-expand-lg fixed-top busgo-nav">
  <div className="container">
    <a className="navbar-brand busgo-brand" href="/">GoBus</a>
    <button className="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span className="navbar-toggler-icon" />
    </button>
    <div className="collapse navbar-collapse" id="mainNav">
      <ul className="navbar-nav mx-auto mb-2 mb-lg-0">
        <li className="nav-item"><a className="nav-link" href="/" data-target="home">Home</a></li>
        <li className="nav-item"><a className="nav-link" href="/offer" data-target="offers">Offers</a></li>
        <li className="nav-item"><a className="nav-link" href="/routes" data-target="routes">Routes</a></li>
        {/* <li className="nav-item"><a className="nav-link" href="#faq" data-target="faq">FAQ</a></li> */}
        <li className="nav-item"><a className="nav-link" href="/contact" data-target="contact">Contact</a></li>
      </ul>
      <div className="d-flex gap-2 nav-actions">
        <a href="/login" className="btn btn-outline-light btn-login">Login</a>
        <a href="/register" className="btn btn-busgo">Signup</a>
      </div>
    </div>
  </div>
</nav>
    </>
  )
}

export default Header