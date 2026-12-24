
import Footer from '@/Components/Footer'
import Header from '@/Components/Header'

export default function MainLayout({ children }) {
    return (
        <div className="app-layout">
            <Header />

            <main>
                {children}
            </main>
            <Footer />
        </div>
    )
}
