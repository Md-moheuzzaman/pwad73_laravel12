
import Footer from '@/Components/Footer'
import Header from '@/Components/Header'

export default function MainLayout({ children }) {
    return (
        <>
            <Header />

            <main>
                {children}
            </main>
            <Footer />
        </>
    )
}
